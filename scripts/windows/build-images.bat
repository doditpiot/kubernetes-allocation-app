@echo off
REM Author: HAMAILI Ahmed-IMAD
cd /d %~dp0\..\..
docker build -t allocation-php:local app\php
docker build -t allocation-nginx:local app\nginx
