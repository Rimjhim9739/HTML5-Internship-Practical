\# Week 4 Day 4 – Testing \& Debugging Log



\## 1. Feature Testing

Created five Laravel PHPUnit feature tests covering:

\- Homepage loads successfully.

\- User registration.

\- User login.

\- Post creation.

\- Post deletion.



Test execution:

\- Command: `php artisan test`

\- Result: 30 tests passed (as reported by the test run).

\- Status: Passed.



\## 2. Laravel Debugbar Profiling



Installed Laravel Debugbar using Composer.



Package: fruitcake/laravel-debugbar



Homepage profiling results:

\- Database queries: 2

\- Memory usage: 3 MB

\- Response time: 278 ms



\## 3. Debugging Demonstration



Used Laravel debugging functions:



\- `dump()` to inspect the post count.

\- `dd()` to inspect the value and stop execution.

\- `Log::info()` to record debugging information.



Observed post count: 0.



Verified the log entry in:

`storage/logs/laravel.log`



Log message:

`Debug demo: Post count checked`



\## 4. Simulated Error and Fix



Observed an application error caused by an empty APP\_KEY in the local `.env` file.



Resolution:

\- Generated a new application key using `php artisan key:generate`.

\- Cleared cached configuration using `php artisan optimize:clear`.

\- Verified that the homepage loaded successfully afterward.



\## 5. Error Logging



Verified Laravel logging through:

`storage/logs/laravel.log`



The application successfully recorded INFO-level debugging messages.



\## 6. Cleanup



Removed the temporary debugging route after testing.

Cleared Laravel caches successfully.



\## Conclusion



Completed feature testing, Debugbar profiling, debugging demonstrations, and basic Laravel logging. All five newly created feature tests passed as part of the reported successful test run.



