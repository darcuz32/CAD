#!/bin/bash
# Reinicia la base de datos "cad" y deja el estado inicial de la app más datos de prueba.
# Uso (desde la carpeta del proyecto): bash scripts/reset-test-db.sh
# Requiere que MySQL esté iniciado. Destruye la base actual: haz un respaldo antes si lo necesitas.
set -e
php -r '$p=new mysqli("localhost","root","",""); $p->query("DROP DATABASE IF EXISTS cad"); $p->query("CREATE DATABASE cad CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"); echo "base de datos recreada\n";'
php spark migrate -n "CodeIgniter\Shield"
php spark migrate -n "CodeIgniter\Settings"
php spark migrate
php spark db:seed InitialStateSeeder
php spark db:seed MockDataSeeder
echo "listo: estado inicial + datos de prueba (contraseña de los usuarios de prueba: Demo12345!)"
