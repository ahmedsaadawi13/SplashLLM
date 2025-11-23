<?php
// FILE: /app/helpers/PromptHelper.php

class PromptHelper {

    public static function renderTemplate($templateText, $variables = []) {
        $rendered = $templateText;

        foreach ($variables as $key => $value) {
            $placeholder = '{{' . $key . '}}';
            $rendered = str_replace($placeholder, $value, $rendered);
        }

        $rendered = preg_replace('/\{\{[a-zA-Z0-9_]+\}\}/', '', $rendered);

        return $rendered;
    }

    public static function extractVariables($templateText) {
        preg_match_all('/\{\{([a-zA-Z0-9_]+)\}\}/', $templateText, $matches);

        return array_unique($matches[1]);
    }

    public static function validateVariables($templateText, $providedVariables) {
        $requiredVariables = self::extractVariables($templateText);
        $missing = [];

        foreach ($requiredVariables as $var) {
            if (!isset($providedVariables[$var])) {
                $missing[] = $var;
            }
        }

        return [
            'valid' => empty($missing),
            'missing' => $missing,
            'required' => $requiredVariables
        ];
    }

    public static function previewTemplate($templateText, $sampleVariables = []) {
        $variables = self::extractVariables($templateText);

        $previewVars = [];
        foreach ($variables as $var) {
            if (isset($sampleVariables[$var])) {
                $previewVars[$var] = $sampleVariables[$var];
            } else {
                $previewVars[$var] = "[{$var}]";
            }
        }

        return self::renderTemplate($templateText, $previewVars);
    }

    public static function formatSystemPrompt($basePrompt, $additionalContext = '') {
        $prompt = trim($basePrompt);

        if (!empty($additionalContext)) {
            $prompt .= "\n\n" . trim($additionalContext);
        }

        return $prompt;
    }
}
