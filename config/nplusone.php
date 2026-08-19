return [
    /*
     * Рекомендуется не включать детектор на продакшне
     */
    'enabled' => env('NPLUSONE_ENABLED', env('APP_ENV') === 'local'),

    /*
     * Стратегия: 
     * 'log'       - только запись в laravel.log
     * 'exception' - бросать NPlusOneException (ошибка 500)
     * 'both'      - Логировать, а после 500
     */
    'strategy' => env('NPLUSONE_STRATEGY', 'log'),

    /*
     * Сколько одинаковых запросов допустимо
     */
    'threshold' => 3,

    /*
     * Блок на запрос из рендерящегося blade
     */
    'block_blade_queries' => true.
];