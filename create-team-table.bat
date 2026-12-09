@echo off
cd /d "d:\wampp64\mysql\bin"
mysql -u root deranexa < "d:\wampp64\www\crazy\create-team-table.sql"
pause
