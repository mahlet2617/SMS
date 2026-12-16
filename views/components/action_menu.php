<?php

use App\Core\Csrf;

function ui_action_menu(array $actions): string
{
    $html = '<details class="action-menu"><summary aria-label="Row actions">•••</summary><div class="action-menu-popover">';
    foreach ($actions as $action) {
        $label = htmlspecialchars((string) ($action['label'] ?? ''));
        $tone = htmlspecialchars((string) ($action['tone'] ?? ''));
        if (!empty($action['href'])) {
            $href = htmlspecialchars((string) $action['href']);
            $html .= '<a class="' . $tone . '" href="' . $href . '">' . $label . '</a>';
            continue;
        }
        if (!empty($action['form'])) {
            $form = htmlspecialchars((string) $action['form']);
            $confirm = htmlspecialchars((string) ($action['confirm'] ?? ''));
            $html .= '<form method="post" action="' . $form . '" data-confirm="' . $confirm . '">';
            $html .= '<input type="hidden" name="_csrf" value="' . htmlspecialchars(Csrf::token()) . '">';
            foreach (($action['fields'] ?? []) as $name => $value) {
                $html .= '<input type="hidden" name="' . htmlspecialchars((string) $name) . '" value="' . htmlspecialchars((string) $value) . '">';
            }
            $html .= '<button class="' . $tone . '" type="submit">' . $label . '</button></form>';
        }
    }
    return $html . '</div></details>';
}
