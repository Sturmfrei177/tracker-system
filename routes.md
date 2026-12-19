# Routes

Output of `php artisan route:list`:

```text
  GET|HEAD  / ........................................................................................... home › InstrumentController@home
  GET|HEAD  instruments ................................................................... instruments.index › InstrumentController@index
  GET|HEAD  instruments/{id} ................................................................ instruments.show › InstrumentController@show
  GET|HEAD  storage/{path} .......... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} ... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up ............................... vendor/laravel/framework/src/Illuminate/Foundation/Configuration/ApplicationBuilder.php:224

                                                                                                                        Showing [6] routes
```
