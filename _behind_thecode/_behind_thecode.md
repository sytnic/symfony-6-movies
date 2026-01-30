### Code:

https://github.com/codewithdary/symfony-6-course

### Course:

https://www.youtube.com/watch?v=QPky3r2prEI

### VS Extensions

Какие extensions у него в VSCode:
- Community material theme
- PHP Intelephense - by Ben Mewburn
- PHPDoc Comment - by Rex Shi
- PHP Namespace Resolver - by Mehedi Hassan
- HTML Snippets - by Mohamed Abusaid
- Javascript (JS6) code snippets - by charalampos karypidis
- Symfony code snippets And Twig Support & Yaml - by Nadim Al Abdou
- Symfony for VSCode - by TheNouillet
- Twig - by whatwedo
- Twig Language 2 - by mblode
- Twig Language - by mblode

also:  
- VScode Great Icons - by Emmanuel Beziat
- Bracket Pair Colorizer - by CoenraadS
- Emmet Live by - Yuri Semeniuk

## Install

    composer create-project symfony/skeleton:"6.4.*" my_project_directory

Установленная версия:

    bin/console --version

## Debug bar Error

> Если не загружается debug toolbar, нужна строчка в конфигурации Apache

> Это также влияет на работу маршрутов, которые иначе могут не работать!

    FallbackResource /index.php

Пример

    ServerName symfony.local
    ServerAdmin webmaster@localhost
    DocumentRoot /home/user/server/symfony.local/public/
    <Directory /home/user/server/symfony.local/public/>
        Options Indexes FollowSymLinks MultiViews
        AllowOverride All
        Require all granted
        FallbackResource /index.php
    </Directory>

Ссылки

https://modern-develop.ru/blogs/oshibka-error-occurred-while-loading-web-debug-toolbar-v-symfony

https://symfony.com/doc/current/setup/web_server_configuration.html#apache

https://stackoverflow.com/questions/50059794/symfony-4-an-error-occurred-while-loading-the-web-debug-toolbar

## Ошибка доступа к raw.githubusercontent.com/.../index.json при установке Symfony

> Этот репозиторий создан с работающим https://raw.githubusercontent.com/symfony/recipes/flex/main/index.json,  
> решения не понадобились.  

    curl error 28 while downloading https://raw.githubusercontent.com/symfony/recipes/flex/main/index.json: Failed to connect to raw.githubusercontent.com port 443  after 10000 ms: Timeout was reached

По какой-то причине доступ к этому ресурсу ограничен. Также может не работать SSL или неправильно работать цепочка SSL.  

Еще раз проверить доступ можно так

    curl https://raw.githubusercontent.com/symfony/recipes/flex/main/index.json


Возможное решение здесь.   
https://github.com/symfony/symfony/discussions/48733   


После частичной остановившейся установки в файле `my_project_directory\composer.json` внизу есть блок 

    "extra": {
        "symfony": {
            "allow-contrib": false,
            "require": "6.4.*"
        }
    }

Добавить сюда строчку, по которой есть доступ к нужному ресурсу  

    "extra": {
       "symfony": {
           "allow-contrib": false,
           "require": "6.2.*",
           "endpoint": ["https://raw.githack.com/symfony/recipes/flex/main/index.json"]
       }
   }

И после этого запустить 

    composer require webapp

Cпособ помог. Но также то работал, то не работал доступ к `https://repo.packagist.org/packages.json` и `https://repo.packagist.org/p2/symfony/webapp-pack.json`, которые нужны при установке командой `composer require webapp`.  
Также всплывала ошибка 

    `Executing script importmap:require [KO] [KO] Script importmap:require returned with error code 255`.

Советы были такие:

    Ошибка «Executing script importmap:require [KO] [KO] Script importmap:require returned with error code 255» возникала из-за попытки загрузить класс «AssetDependency» из пространства «Symfony\Component\AssetMapper». 

    Решение заключалось в использовании другой версии пакета, например symfony/stimulus-bundle:2.x-dev, которая, по мнению разработчиков, работала без ошибок.

Как при такой проблеме установить скелетон, а не webapp - не удалось выяснить.  

## Файлы compose...yaml

После установки они мешают отключить Docker и вступают в конфликт с файлом `docker-compose.yml`.  
Решение - переименовать их в `off-compose..yaml`.  

## 6. Controllers

Устаревшая команда.  
Команда для настройки конфигурации аннотации для контроллеров. Вообще, их 4 вида YAML, XML, PHP и аннотации. Вероятно, создаёт файл `config/routes/annotations.yaml` . В современной реализации это не нужно.     
https://symfony.com/doc/5.x/page_creation.html#annotation-routes   

    composer require annotations

Список команд

    bin/console

Пример команды

    bin/console help

Установка maker'a  
https://symfony.com/bundles/SymfonyMakerBundle/current/index.html  

    composer require --dev symfony/maker-bundle

Список команд maker'a

    php bin/console list make

Создание контроллера  
https://symfony.com/doc/current/controller.html#generating-controllers  

    symfony console make:controller MoviesController
    # or
    php bin/console make:controller MoviesController

Устаревший способ реализации маршрутов, введённый при PHP 7.1: 

```php
    /**
     * oldMethod
     * 
     * @Route("/old", name="old")
     */
    public function oldMethod(): JsonResponse
    {
        return $this->json([
            'message' => 'Old method',
            'path' => 'src/Controller/MoviesController.php',
        ]);
    }
```

Сейчас используются аннотации прямо перед объявлением метода.

```php
    #[Route('/movie', name: 'movies')]
    public function index(): JsonResponse
    {
        // ...
    }
```

## 7. Route Parameters in Symfony

Указание маршрута с параметром:

    #[Route('/movies/{name}', name: 'movies')]

Посмотреть все существующие маршруты из терминала:

    bin/console debug:router

Пример ответа

    ---------------- -------- -------- ------ --------------------------
    Name             Method   Scheme   Host   Path
    ---------------- -------- -------- ------ --------------------------
    _preview_error   ANY      ANY      ANY    /_error/{code}.{_format}
    movies           ANY      ANY      ANY    /movies/{name}
    ---------------- -------- -------- ------ --------------------------

Указать метод маршрута

    #[Route('/movies/{name}', name: 'movies', methods:['GET', 'HEAD'])]

Вывод

    ---------------- ---------- -------- ------ --------------------------
    Name             Method     Scheme   Host   Path
    ---------------- ---------- -------- ------ --------------------------
    _preview_error   ANY        ANY      ANY    /_error/{code}.{_format}
    movies           GET|HEAD   ANY      ANY    /movies/{name}
    ---------------- ---------- -------- ------ --------------------------

Необязательный параметр, использовать параметр по умолчанию

    #[Route('/movies/{name}', name: 'movies', defaults:['name' => null], methods:['GET', 'HEAD'])]

## 8. Views in Symfony 

Установка папки template и базового twig-шаблона  

    composer require twig

Настройка Emmet в VS Code для удобной работы в twig-файлах

- File > Preferences > Settings 
- Вбить в поиск `settings`
- Нужно добраться до файла `settings.json`. Можно в `Editor: Font Ligatures` нажать по ссылке `Edit in settings.json`
- В любом месте файла добавляем строку

      "emmet.includeLanguages": {"twig": "html"},

После настройки контроллера и добавления html-тегов в twig-файл, можно получить страницу в браузере.

Twig позволяет также исследовать полученную из контроллера переменную так:

    {{ dump(title) }}

Условный оператор в twig:

```twig

{% if title %}
    <p>{{ title }} is a movie</p>
{% else %}
    <p>No title has been set.</p>
{% endif %} 
```

## 9. Twig in Symfony

В файле `config\packages\twig.yaml` можно самому определить глобальные переменные для twig, которые будут использованы везде. Для этого нужно добавить секцию `globals`:

    twig:
        file_name_pattern: '*.twig'
        globals:
            author: Code With Dary

## 10. 

