
Have you ever had a Blade page take several seconds to render, and you can't figure out why? By the time you figure out N+1, you've checked everything from a clogged cache to a slow internet connection.
I once ran into this problem, too. I realized it was N+1, but before I could, I had to rule out other possible issues, which took some time. This package allows you to rule out the N+1 issue by excluding it.

It's also possible to track requests specifically from the blade and block them to create a "All information comes from the controller" culture.

Why do you need another N+1 detector?
Laravel's standard `preventLazyLoading` function is good, but it works on an all-or-nothing principle: either it does nothing or it crashes the application.
My package offers two modes: "soft" (logging only) and "strict" (returning a 500 error).
It groups queries by where they occur in the code, making it much easier to find the source of a problem in large projects.

Знакома ситуация, когда Blade-страница рендерится несколько секунд, и вы не понимаете почему? Пока вы доберетесь до мысли об N+1, вы успеете проверить всё: от забитого кэша до медленного интернета.
Вот и я как то раз столкнулся с такой проблемой, я понял, что проблема в N+1, но перед этим пришлось исключить другие возможные проблемы, что заняло какое то время, а данный пакет предлагает исключить путем исключения возможнойю проблемы с N+1

Также есть возможность отслеживать запросы конкретно из blade и блокировать их, чтобы создать культуру "Вся информация - от контроллера"

Зачем нужен еще один детектор N+1?
Стандартная функция `preventLazyLoading` в Laravel хороша, но она работает по принципу «всё или ничего»: либо не делает ничего, либо приводит к сбою приложения.
Мой пакет предлагает два режима: «мягкий» (только логирование) и «строгий» (выдача ошибки 500).
Он группирует запросы по месту их возникновения в коде, что значительно упрощает поиск источника проблемы в крупных проектах.