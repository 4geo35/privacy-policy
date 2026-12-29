## [2.1.0] - 2026-12-29

### Added

- Новая страница **«Пользовательское соглашение»** (`/site-usage`, маршрут `web.site-usage`):
    - контроллер: метод `siteUsage()` в `PageController`;
    - вьюха `web/pages/site-usage.blade.php` и инклуды `includes/site-usage-metas`, `includes/site-usage-breadcrumbs`;
    - зеркальные вьюхи в `livewire/web/` (при наличии).
- Метод `getSiteUsageData()` в `PageDataActionsManager` с текстом из репозитория `policy-text` (`site-usage.md`).
- Параметры страницы: `{home}`, `{cookies-policy}`, `{policy}`, `{user-agreement}`, `{site-usage}`, `{data}`, `{phone}`, `{goals}`,`{org}`, `{services}`, `{params}`, `{address}`, `{email}`.
- Подтягивание блоков для медицинских организаций в текст соглашения:
    - `{medinfo-usage}` → `medinfo-usage.md`;
    - `{medinfo-after-effects}` → `medinfo-after-effects.md`;
    - включается флагом `pullMedInfo` в конфиге (`env POLICY_MEDINFO`); при выключенном флаге плейсхолдеры заменяются пустой строкой.
- Параметры `{medinfo-usage}` и `{medinfo-after-effects}` заменяются до общих параметров, поэтому внутри подтянутых блоков тоже работают `{phone}`, `{email}` и остальные подстановки.
- Конфиг-ключи: `siteUsagePageTitle`, `siteUsageMarkdownUrl`, `medInfoUsageMarkdownUrl`, `medInfoAfterEffectsMarkdownUrl`, `pullMedInfo`, `phone`, `org`, `goals`, `services`.

### Changed

- Методы `PageDataActionsManager` (`getPrivacyData`, `getAgreementData`, `getCookiesData`, `getCookiesPolicyData`, `getSiteUsageData`) переписаны на единый конвейер:
    - `buildPageData()` — скачивание markdown, замена параметров, конвертация в HTML;
    - `resolveParam()` / `resolveLink()` — карты простых и ссылочных параметров;
    - `buildList()` — формирование списков из строк с разделителем ` ; ` (замена `replaceData()` и `replaceGoals()`).
- Медблоки кэшируются отдельными ключами (`medInfo-usage-markdown-data`, `medInfo-after-effects-markdown-data`) — наравне с текстами страниц, срок жизни тот же.

### Deprecated

- Защищённые методы `replaceData()` и `replaceGoals()` удалены. Если проект переопределяет менеджер через `customPageDataActionsManage` и полагается на них — замените на `buildList()`.

### Notes

- Кэш текстов живёт 24 часа: изменения в md-файлах на GitHub подхватываются в течение суток либо по `php artisan cache:clear`.
- Поведение `{params}` унифицировано: пустое значение схлопывается вместе с запятой на всех страницах, включая cookies-policy. Если на cookies-policy значение ожидалось без запятой-префикса — проверьте отображение после обновления.
