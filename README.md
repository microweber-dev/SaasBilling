# SaasBilling



## Run module migrations

```sh
php artisan module:migrate SaasBilling
```



## Publish module assets

```sh
php artisan module:publish SaasBilling
```




### Use module assets in your .blade.php file

Using vite assets
```blade
{{ module_vite('modules/saasbilling/dist', 'resources/assets/js/app.js') }}
{{ module_vite('modules/saasbilling/dist', 'resources/assets/sass/app.scss') }}
```


Using static assets
```blade
{{ asset('modules/saasbilling/img/icon.svg') }}
 ```

### module config values
```php
config('modules.saasbilling.name')
```



### Module views

Extend master layout

```php
@extends('modules.saasbilling::layouts.master')
```

Use Module view

```php
view('modules.saasbilling::example')
```
