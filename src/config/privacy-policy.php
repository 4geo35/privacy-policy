<?php

return [
    "useBreadcrumbs" => true,
    "privacyPageTitle" => "Политика в отношении обработки персональных данных",
    "agreementPageTitle" => "Согласие на обработку персональных данных",
    "cookiesPolicyPageTitle" => "Политика использования cookie-файлов",

    "company" => env("POLICY_COMPANY","«ГИС»"),
    "address" => env("POLICY_ADDRESS","г.Вологда"),
    "email" => env("POLICY_EMAIL","dev@gis4biz.ru"),
    "params" => env("POLICY_PARAMS","ИНН ОГРН"),
    "data" => env("POLICY_DATA",""), // Строка разделенная " ; "

    "privacyMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/policy.md",
    "agreementMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/agreement.md",
    "cookiesMarkdownUrl" => "https://raw.githubusercontent.com/4geo35/policy-text/refs/heads/master/cookies.md",
    "cookiesPolicyMarkdownUrl" => "https://github.com/4geo35/policy-text/raw/refs/heads/master/cookies-policy.md",

    "customPageWebController" => null,
    "customPageDataActionsManage" => null,
    "customNotificationComponent" => null,
];
