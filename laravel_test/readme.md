Create a new Laravel Project

Requirements
- PHP (Download latest .zip)
- Composer
- Node.js Requires v25+

Steps
1) Open powershell or terminal in VS Code
2) Run 'composer global require laravel/installer'
3) Run 'laravel new {project name}'
4) Can select any configs during install
5) Once the project is created, run 'cd {project name}'
6) Run 'php artisan key:generate' This will generate the app key
7) Run 'npm install'
8) Run 'npm run build'
9) App is ready to code/run


To run the app
1) Make sure the terminal is inside the correct folder. Can enter the folder by running 'cd {project name}' 
2) Run 'php artisan serve'
3) Go to a browser and enter 'http://127.0.0.1:8000'

Run the app on a specific port
1) Run 'php artisan serve --port={port number}'
2) Go to a browser and enter 'http://127.0.0.1:{port number}}'

Run the app on a specific host and port
1) Run 'php artisan serve --host=0.0.0.0 --port=8080


Run database migrations (For Creating tables and columns from laravel app)
1) 'php artisan migrate'


What is a controller?
- Handles HTTP requests
- Application Flow
- Interaction between models and views

How to make a new controller?
1) 'php artisan make:controller {Controller Name}'

How to make a new resource controller
1) 'php artisan make:controller {Controller Name} --resource'

How to make a new API Resoruce controller
1) 'php artisan make:controller {Controller Name} --api'


What is a Model?
- Query data
- Creating records
- Updating records
- Defining relationships

How to make a model
1) 'php artisan make:model {Model name}'