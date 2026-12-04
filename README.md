# Extend a dedicated helper with a Laravel macro

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `ReportLabels.php` to `app/Services/ReportLabels.php`. Change its namespace to `App\Services` and import `App\Services\ReportLabels` wherever you use it.
3. Import ReportLabels in AppServiceProvider and call `ReportLabels::register()` in `boot()`.
4. Call the registered `batch()` formatter from a Blade view or report service after Laravel boots.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $label = ReportLabels::batch(17);
   // Batch 0017
   ~~~

6. Render a fixture with batch 17 and verify zero-padding. Keep the macro name owned by this helper. Copy `ReportLabelsTest.php` to `tests/Unit/ReportLabelsTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ReportLabelsTest`.

[Laravel documentation](https://laravel.com/docs/13.x/collections#extending-collections)
