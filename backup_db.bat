@echo off
set FECHA=%date:~6,4%-%date:~3,2%-%date:~0,2%_%time:~0,2%-%time:~3,2%
set FECHA=%FECHA: =0%
set CARPETA_BACKUP=C:\backups_restaurante_scz

if not exist "%CARPETA_BACKUP%" mkdir "%CARPETA_BACKUP%"

C:\xampp\mysql\bin\mysqldump.exe -u root restaurante_scz > "%CARPETA_BACKUP%\respaldo_scz_%FECHA%.sql"

echo Respaldo completado en %CARPETA_BACKUP%\respaldo_scz_%FECHA%.sql
