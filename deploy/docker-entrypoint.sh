#!/bin/bash
service php8.2-fpm start
exec apachectl -D FOREGROUND
