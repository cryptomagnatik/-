<?php

declare(strict_types=1);

namespace OpenWorld;

final class ToursRepository
{
    public function all(): array
    {
        return [
            [
                "id" => "egypt",
                "image" => "./images/egypt.png",
                "country" => "Єгипет",
                "city" => "Шарм-ель-Шейх",
                "duration" => "7 днів",
                "price" => 36000
            ],
            [
                "id" => "china",
                "image" => "./images/china.jpeg",
                "country" => "Китай",
                "city" => "Пекін",
                "duration" => "8 днів",
                "price" => 72000
            ],
            [
                "id" => "turkey",
                "image" => "./images/turkey.jpg",
                "country" => "Туреччина",
                "city" => "Анталія",
                "duration" => "7 днів",
                "price" => 39000
            ],
            [
                "id" => "albania",
                "image" => "./images/albania.jpg",
                "country" => "Албанія",
                "city" => "Саранда",
                "duration" => "7 днів",
                "price" => 34000
            ],
            [
                "id" => "bulgaria",
                "image" => "./images/bulgaria.jpeg",
                "country" => "Болгарія",
                "city" => "Сонячний берег",
                "duration" => "9 днів",
                "price" => 25000
            ],
            [
                "id" => "montenegro",
                "image" => "./images/montenegro.jpg",
                "country" => "Чорногорія",
                "city" => "Будва",
                "duration" => "10 днів",
                "price" => 42000
            ]
        ];
    }
}