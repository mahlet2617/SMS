<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Audit;
use App\Models\Passkey;
use App\Models\User;
use lbuchs\WebAuthn\Binary\ByteBuffer;
use lbuchs\WebAuthn\WebAuthn;

final class PasskeyController extends Controller
{
    private function rpId(): string
    {
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $parsed = parse_url('//' . $host, PHP_URL_HOST);
        $rpId = is_string($parsed) ? strtolower($parsed) : 'localhost';
        return $rpId === '' ? 'localhost' : $rpId;
    }

    private function webAuthn(): WebAuthn
    {
        return new WebAuthn('University SMS', $this->rpId(), ['none'], true);
    }

    private function binary(string $base64Url): string
    {
        return ByteBuffer::fromBase64Url($base64Url)->getBinaryString();
    }

    private function jsonBody(): array
    {
        $body = json_decode((string) file_get_contents('php://input'), true);
        return is_array($body) ? $body : [];
    }

    private function requireJsonCsrf(array $body): void
    {
        if (!Csrf::verify(is_string($body['_csrf'] ?? null) ? $body['_csrf'] : null)) {
            $this->json(['error' => 'Invalid CSRF token.'], 419);
        }
    }

    public function manage(): void
    {
        $this->requireAuth();
        $this->view('passkeys/manage', [
            'title' => 'Passkeys',
            'passkeys' => (new Passkey())->forUser((int) Session::get('user_id')),
        ]);
    }

    public function registerOptions(): void
    {
        $this->requireAuth();
        $userId = (int) Session::get('user_id');
        $user = (new User())->find($userId);
        if ($user === null) {
            $this->json(['error' => 'Account not found.'], 404);
        }
        $wa = $this->webAuthn();
        $credentialIds = (new Passkey())->credentialIds($userId);
        $args = $wa->getCreateArgs(
            pack('N', $userId),
            (string) $user['email'],
            (string) $user['name'],
            60,
            true,
            false,
            null,
            $credentialIds
        );
        $_SESSION['passkey_challenge'] = $wa->getChallenge()->getBinaryString();
        $_SESSION['passkey_action'] = 'register';
        $this->json($args);
    }

    public function registerVerify(): void
    {
        $this->requireAuth();
        $body = $this->jsonBody();
        $this->requireJsonCsrf($body);
        $challenge = $_SESSION['passkey_challenge'] ?? null;
        if (!is_string($challenge) || ($_SESSION['passkey_action'] ?? null) !== 'register') {
            $this->json(['error' => 'Passkey challenge is missing or expired.'], 400);
        }
        try {
            $response = $body['response'] ?? [];
            $wa = $this->webAuthn();
            $data = $wa->processCreate(
                $this->binary((string) ($response['clientDataJSON'] ?? '')),
                $this->binary((string) ($response['attestationObject'] ?? '')),
                $challenge,
                false,
                true,
                false,
                false
            );
            $credentialId = $data->credentialId->getBinaryString();
            $userId = (int) Session::get('user_id');
            (new Passkey())->create([
                'user_id' => $userId,
                'credential_id' => $credentialId,
                'public_key' => $data->credentialPublicKey,
                'sign_count' => (int) ($data->signatureCounter ?? 0),
                'transports' => implode(',', is_array($body['transports'] ?? null) ? $body['transports'] : []),
                'aaguid' => is_string($data->AAGUID ?? null) ? $data->AAGUID : '',
                'device_name' => trim((string) ($body['device_name'] ?? 'Passkey')) ?: 'Passkey',
                'backed_up' => (int) ($data->isBackedUp ?? false),
            ]);
            unset($_SESSION['passkey_challenge'], $_SESSION['passkey_action']);
            (new Audit())->log($userId, 'passkey_registered', 'A passkey was registered.');
            $this->json(['success' => true]);
        } catch (\Throwable $exception) {
            $this->json(['error' => 'Passkey registration failed.'], 400);
        }
    }

    public function loginOptions(): void
    {
        $wa = $this->webAuthn();
        $args = $wa->getGetArgs([], 60, true, true, true, true, true, false);
        $_SESSION['passkey_challenge'] = $wa->getChallenge()->getBinaryString();
        $_SESSION['passkey_action'] = 'login';
        $this->json($args);
    }

    public function loginVerify(): void
    {
        $body = $this->jsonBody();
        $this->requireJsonCsrf($body);
        $challenge = $_SESSION['passkey_challenge'] ?? null;
        if (!is_string($challenge) || ($_SESSION['passkey_action'] ?? null) !== 'login') {
            $this->json(['error' => 'Passkey challenge is missing or expired.'], 400);
        }
        try {
            $response = $body['response'] ?? [];
            $credentialId = $this->binary((string) ($response['id'] ?? ''));
            $credential = (new Passkey())->findByCredentialId($credentialId);
            if ($credential === null || (int) $credential['status'] !== 1) {
                $this->json(['error' => 'Passkey or account is unavailable.'], 403);
            }
            $userHandle = $this->binary((string) ($response['userHandle'] ?? ''));
            if ($userHandle !== pack('N', (int) $credential['user_id'])) {
                $this->json(['error' => 'Passkey user identity mismatch.'], 403);
            }
            $wa = $this->webAuthn();
            $wa->processGet(
                $this->binary((string) ($response['clientDataJSON'] ?? '')),
                $this->binary((string) ($response['authenticatorData'] ?? '')),
                $this->binary((string) ($response['signature'] ?? '')),
                (string) $credential['public_key'],
                $challenge,
                (int) $credential['sign_count'],
                false,
                true
            );
            $newCounter = $wa->getSignatureCounter();
            if (is_int($newCounter)) {
                (new Passkey())->used((int) $credential['id'], $newCounter);
            }
            Session::regenerate();
            Session::put('user_id', (int) $credential['user_id']);
            Session::put('role', \App\Core\Authorization::canonicalRole((string) $credential['role']) ?? (string) $credential['role']);
            Session::put('name', $credential['name']);
            Session::put('last_activity', time());
            (new User())->touchLogin((int) $credential['user_id']);
            (new Audit())->log((int) $credential['user_id'], 'passkey_login', 'User signed in with a passkey.');
            unset($_SESSION['passkey_challenge'], $_SESSION['passkey_action']);
            $this->json(['success' => true, 'redirect' => '/dashboard']);
        } catch (\Throwable $exception) {
            $this->json(['error' => 'Passkey authentication failed.'], 403);
        }
    }

    public function delete(): void
    {
        $this->requireAuth();
        $this->csrf();
        (new Passkey())->delete((int) ($_POST['id'] ?? 0), (int) Session::get('user_id'));
        (new Audit())->log((int) Session::get('user_id'), 'passkey_removed', 'A passkey was removed.');
        Session::flash('success', 'Passkey removed.');
        $this->redirect('/passkeys');
    }
}
