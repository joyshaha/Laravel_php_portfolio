## Commnds used

install in mac

- /bin/bash -c "$(curl -fsSL https://php.new/install/mac)"
- php -v
- source <path>/.bash_profile
- composer -V
- laravel --version
- npm -v
- node -v



create laravel app

- laraval new portfolio --no-boost
- cd portfolio
- omposer run dev


Datatbase work

- php artisan make:model Project -m
- php artisan migrate

- php artisan tinker
- php artisan test

- php artisan make:controller Admin/ProjectController --resource --model:Project [Controller create]
  - php artisan route:list [Check routes]
- php artisan storage:link [Image bindings with storage in public folder]


- php artisan key:generate --show

- php artisan db:seed [for admin logging functionality]