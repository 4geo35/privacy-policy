### Установка

Добавить в `tailwind.config.js`, созданный в пакете `tailwindcss-theme`.

    "./vendor/4geo35/privacy-policy/src/resources/views/web/**/*.blade.php",
    "./vendor/4geo35/privacy-policy/src/resources/views/livewire/web/**/*.blade.php",

#### Views

Сокращение для представлений: `pp`

#### Livewire Components

Web

- `pp-cookies-notification`: предупреждение о сборе данных

#### Config

Название файла: `privacy-policy`

- `useBreadcrumbs` => `true`
- `privacyPageTitle` => `Политика в отношении обработки персональных данных`
- `agreementPageTitle` => `Согласие на обработку персональных данных`
- `company` => `env("POLICY_COMPANY","«ГИС»")`
- `address` => `env("POLICY_ADDRESS","г.Вологда")`
- `email` => `env("POLICY_EMAIL","dev@gis4biz.ru")`
- `params` => `env("POLICY_PARAMS","ИНН ОГРН")`
- `data` => `env("POLICY_DATA","")`: Строка разделенная " ; "

#### Routes

Файл `web.php`, `middleware(["web"])`

- `web.privacy-policy` => `privacy-policy`
- `web.user-agreement` => `user-agreement`
