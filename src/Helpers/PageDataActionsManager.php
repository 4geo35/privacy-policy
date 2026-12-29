<?php

namespace GIS\PrivacyPolicy\Helpers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class PageDataActionsManager
{
    public function getPrivacyData(): string
    {
        return $this->buildPageData(
            config("privacy-policy.privacyMarkdownUrl"),
            "privacy-markdown-data",
            ["{org}", "{params}", "{email}", "{data}"],
            ["{home}", "{policy}"]
        );
    }

    public function getAgreementData(): string
    {
        return $this->buildPageData(
            config("privacy-policy.agreementMarkdownUrl"),
            "agreement-markdown-data",
            ["{org}", "{params}", "{address}", "{email}", "{data}"]
        );
    }

    public function getCookiesData(): string
    {
        return $this->buildPageData(
            config("privacy-policy.cookiesMarkdownUrl"),
            "cookies-markdown-data",
            ["{org}", "{app}"],
            ["{policy}"]
        );
    }

    public function getCookiesPolicyData(): string
    {
        return $this->buildPageData(
            config("privacy-policy.cookiesPolicyMarkdownUrl"),
            "cookies-policy-markdown-data",
            ["{org}", "{params}", "{address}", "{email}", "{data}"],
            ["{home}"]
        );
    }

    public function getSiteUsageData(): string
    {
        return $this->buildPageData(
            config("privacy-policy.siteUsageMarkdownUrl"),
            "site-usage-markdown-data",
            ["{org}", "{params}", "{address}", "{email}", "{phone}", "{goals}", "{data}", "{services}"],
            ["{home}", "{policy}", "{cookies-policy}", "{user-agreement}", "{site-usage}"],
            true // подтягивать медблоки
        );
    }

    /**
     * Скачивает markdown, заменяет параметры и конвертирует в HTML.
     * $textParams — плейсхолдеры с простыми строками из конфига,
     * $linkParams — плейсхолдеры с маршрутами,
     * $withMedinfo — подтягивать медблоки перед заменой общих параметров.
     */

    protected function buildPageData(
        ?string $url,
        string $cacheKey,
        array $textParams = [],
        array $linkParams = [],
        bool $withMedInfo = false
    ): string {
        $markdown = $this->getDataFromUrl($url, $cacheKey);
        if (!$markdown) { return ""; }

        if ($withMedInfo && config("privacy-policy.pullMedInfo")) {
            $medInfoUsage = $this->getDataFromUrl(config("privacy-policy.medInfoUsageMarkdownUrl"), "medInfo-usage-markdown-data") ?? "";
            $medInfoAfterEffects = $this->getDataFromUrl(config("privacy-policy.medInfoAfterEffectsMarkdownUrl"), "medInfo-after-effects-markdown-data") ?? "";
            $markdown = str_replace(["{medinfo-usage}", "{medinfo-after-effects}"], [$medInfoUsage, $medInfoAfterEffects], $markdown);
        } elseif ($withMedInfo) {
            $markdown = str_replace(["{medinfo-usage}", "{medinfo-after-effects}"], "", $markdown);
        }

        foreach ($textParams as $param) {
            $markdown = str_replace($param, $this->resolveParam($param), $markdown);
        }

        foreach ($linkParams as $param) {
            $markdown = str_replace($param, $this->resolveLink($param), $markdown);
        }

        return Str::markdown($markdown);
    }

    protected function getDataFromUrl(string $url, string $key): ?string
    {
        return Cache::remember($key, 60*60*24, function () use ($url) {
            try {
                $client = new Client();
                $response = $client->request("GET", $url);
                if ($response->getStatusCode() == 200) {
                    return $response->getBody()->getContents();
                } else {
                    return null;
                }
            } catch (GuzzleException|ClientException $e) {
                return null;
            }
        });
    }

    protected function resolveParam(string $param): string
    {
        $value = match ($param) {
            "{org}"     => config("privacy-policy.company"),
            "{params}"  => (string) config("privacy-policy.params"),
            "{address}" => config("privacy-policy.address"),
            "{email}"   => config("privacy-policy.email"),
            "{phone}"   => config("privacy-policy.phone", ""),
            "{app}"     => config("app.name"),
            "{data}"    => $this->buildList(config("privacy-policy.data")),
            "{goals}"   => config("privacy-policy.goals",""),
            "{services}" => config("privacy-policy.services",""),
            default     => "",
        };

        // частный случай {params}: пустое значение должно схлопываться вместе с запятой
        if ($param === "{params}") {
            return ! empty($value) ? ", $value" : "";
        }

        return $value;
    }

    protected function resolveLink(string $param): string
    {
        return match ($param) {
            "{home}"           => Route::has("web.home") ? route("web.home") : "/",
            "{policy}"         => route("web.privacy-policy"),
            "{cookies-policy}" => route("web.cookies-policy"),
            "{user-agreement}" => route("web.user-agreement"),
            "{site-usage}" => route("web.site-usage"),
            default            => $param,
        };
    }

    protected function buildList(?string $source): string
    {
        $replaceString = "";
        foreach (explode(" ; ", (string) $source) as $item) {
            if (empty($item)) { continue; }
            $replaceString .= "\n- $item";
        }
        return $replaceString;
    }
}
