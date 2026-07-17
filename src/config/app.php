<?php

return [
    "name"       => getenv("APP_NAME") ?: "app",
    "env"        => getenv("APP_ENV") ?: "development",
    "debug"      => getenv("APP_DEBUG") === "true",
    "url"        => getenv("APP_URL") ?: "",
    "base_path"  => getenv("APP_BASE_PATH") ?: "",
    "timezone"   => getenv("APP_TIMEZONE") ?: "America/Mexico_City",
];
