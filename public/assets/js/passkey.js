(function () {
    'use strict';

    function b64urlToBytes(value) {
        const padding = '='.repeat((4 - (value.length % 4)) % 4);
        const base64 = (value + padding).replace(/-/g, '+').replace(/_/g, '/');
        const binary = atob(base64);
        return Uint8Array.from(binary, (char) => char.charCodeAt(0));
    }

    function bytesToB64url(value) {
        let binary = '';
        value.forEach((byte) => { binary += String.fromCharCode(byte); });
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
    }

    function preparePublicKey(publicKey) {
        const prepared = { ...publicKey };
        if (publicKey.challenge) prepared.challenge = b64urlToBytes(publicKey.challenge);
        if (publicKey.user?.id) prepared.user = { ...publicKey.user, id: b64urlToBytes(publicKey.user.id) };
        if (publicKey.excludeCredentials) {
            prepared.excludeCredentials = publicKey.excludeCredentials.map((credential) => ({
                ...credential,
                id: b64urlToBytes(credential.id),
            }));
        }
        if (publicKey.allowCredentials) {
            prepared.allowCredentials = publicKey.allowCredentials.map((credential) => ({
                ...credential,
                id: b64urlToBytes(credential.id),
            }));
        }
        return prepared;
    }

    function credentialResponse(credential) {
        const response = credential.response;
        const result = {
            id: bytesToB64url(new Uint8Array(credential.rawId)),
            type: credential.type,
            transports: typeof response.getTransports === 'function' ? response.getTransports() : [],
            response: {
                clientDataJSON: bytesToB64url(new Uint8Array(response.clientDataJSON)),
            },
        };
        if (response.attestationObject) {
            result.response.attestationObject = bytesToB64url(new Uint8Array(response.attestationObject));
        }
        if (response.authenticatorData) {
            result.response.authenticatorData = bytesToB64url(new Uint8Array(response.authenticatorData));
        }
        if (response.signature) result.response.signature = bytesToB64url(new Uint8Array(response.signature));
        if (response.userHandle) {
            result.response.userHandle = bytesToB64url(new Uint8Array(response.userHandle));
        }
        return result;
    }

    async function postJson(url, body) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ ...body, _csrf: window.SMS_CSRF_TOKEN }),
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'Passkey request failed.');
        return data;
    }

    const registerButton = document.getElementById('passkey-register');
    if (registerButton) {
        registerButton.addEventListener('click', async () => {
            const status = document.getElementById('passkey-status');
            try {
                const options = await (await fetch('/passkey/register/options')).json();
                const credential = await navigator.credentials.create({ publicKey: preparePublicKey(options.publicKey) });
                const data = credentialResponse(credential);
                await postJson('/passkey/register/verify', {
                    response: data.response,
                    transports: data.transports,
                    device_name: document.getElementById('passkey-device-name')?.value,
                });
                status.textContent = 'Passkey registered. Refreshing…';
                window.location.reload();
            } catch (error) {
                status.textContent = error.message;
            }
        });
    }

    const loginButton = document.getElementById('passkey-login');
    if (loginButton) {
        loginButton.addEventListener('click', async () => {
            const status = document.getElementById('passkey-login-status');
            try {
                const options = await (await fetch('/passkey/login/options')).json();
                const credential = await navigator.credentials.get({ publicKey: preparePublicKey(options.publicKey) });
                const data = credentialResponse(credential);
                const result = await postJson('/passkey/login/verify', {
                    response: { id: data.id, ...data.response },
                });
                window.location.href = result.redirect || '/dashboard';
            } catch (error) {
                status.textContent = error.message;
            }
        });
    }
})();
