<?php

return [
    "useBreadcrumbs" => true,
    "privacyPageTitle" => "Политика в отношении обработки персональных данных",
    "agreementPageTitle" => "Согласие на обработку персональных данных",
    "cookiesPolicyPageTitle" => "Политика использования cookie-файлов",
    "siteUsagePageTitle" => "Пользовательское соглашение",

    "company" => env("POLICY_COMPANY","«ГИС»"),
    "address" => env("POLICY_ADDRESS","г.Вологда"),
    "email" => env("POLICY_EMAIL","dev@gis4biz.ru"),
    "params" => env("POLICY_PARAMS","ИНН ОГРН"),
    "data" => env("POLICY_DATA",""), // Строка разделенная " ; "
    "phone" => env("POLICY_PHONE", ""),
    "services" => env("POLICY_SERVICES", ""), // Строка - перечисление через ", "
    "goals" => env("POLICY_GOALS", ""),

    "privacyMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/policy.md",
    "agreementMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/agreement.md",
    "cookiesMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/cookies.md",
    "cookiesPolicyMarkdownUrl" => "https://github.com/4geo35/policy-text/raw/refs/heads/master/cookies-policy.md",
    "siteUsageMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/site-usage.md",
    "medInfoUsageMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/medinfo-usage.md",
    "medInfoAfterEffectsMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/medinfo-after-effects.md",

    "pullMedInfo" => env("POLICY_MED_INFO", false),

    "customPageWebController" => null,
    "customPageDataActionsManage" => null,
    "customNotificationComponent" => null,
];
