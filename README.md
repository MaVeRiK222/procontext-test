## Тестовое ПроКонтекст

### Поднять контейнеры:

docker-compose up --build

### Запустить миграции:

docker exec procontext-test php artisan migrate

### Методы:
#### - /{code} - GET запрос, производит редирект на полный URL. Если такого кода нет то возвращает 404

#### Параметры:
```
"code": "string" - 6-и значный цифро-буквенный код.
```
#### - /api/links - POST запрос, создает короткую ссылку. 
#### Пример запроса:
```
POST
{
    "url": "https://domain/path"
}
```
#### Параметры:
```
{
    "url": "string" - валидный URL. Обязателен.
}
```
#### Ответ:
```
{
    "code": "GKon6q",
    "short_url": "http://your.domain/GKon6q"
}
```
#### Ответ при невалидном URL
```

{
    "message": "The url field must be a valid URL.",
    "errors": {
        "url": [
            "The url field must be a valid URL."
        ]
    }
}
```

#### - /api/links/{code}/stats - GET запрос, возвращает статистику перехода по коротким ссылкам. Если такого кода нет, то возращает 404

#### Параметры:
```
"code": "string" - 6-и значный цифро-буквенный код. Обязателен.
```
#### Ответ:
```
{
    "url": "https://domain/path/", - полный URL
    "code": "GKon6q", - короткий код
    "clicks": 1, - количество переходов по ссылке
    "created_at": "2026-06-08T13:41:51Z" - время создания ссылки
}
```

