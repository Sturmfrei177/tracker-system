# Routes

Output of `php artisan route:list`:

```text
  GET|HEAD        / ..................................................................................... home › InstrumentController@home
  GET|HEAD        instruments ............................................................. instruments.index › InstrumentController@index
  POST            instruments ............................................................. instruments.store › InstrumentController@store
  GET|HEAD        instruments/create .................................................... instruments.create › InstrumentController@create
  GET|HEAD        instruments/{instrument} .................................................. instruments.show › InstrumentController@show
  PUT|PATCH       instruments/{instrument} .............................................. instruments.update › InstrumentController@update
  DELETE          instruments/{instrument} ............................................ instruments.destroy › InstrumentController@destroy
  GET|HEAD        instruments/{instrument}/edit ............................................. instruments.edit › InstrumentController@edit
  GET|HEAD        sections ...................................................................... sections.index › SectionController@index
  POST            sections ...................................................................... sections.store › SectionController@store
  GET|HEAD        sections/create ............................................................. sections.create › SectionController@create
  GET|HEAD        sections/{section} .............................................................. sections.show › SectionController@show
  PUT|PATCH       sections/{section} .......................................................... sections.update › SectionController@update
  DELETE          sections/{section} ........................................................ sections.destroy › SectionController@destroy
  GET|HEAD        sections/{section}/edit ......................................................... sections.edit › SectionController@edit
  GET|HEAD        storage/{path} .... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT             storage/{path} storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:…
  GET|HEAD        up ......................... vendor/laravel/framework/src/Illuminate/Foundation/Configuration/ApplicationBuilder.php:224

                                                                                                                       Showing [18] routes
```
