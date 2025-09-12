#!/bin/bash

# Script untuk download dependencies offline
echo "Downloading offline dependencies..."

# Buat direktori untuk assets offline
mkdir -p public/assets/offline

# Download Select2
echo "Downloading Select2..."
curl -o public/assets/offline/select2.min.css https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css
curl -o public/assets/offline/select2-bootstrap-5-theme.min.css https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css
curl -o public/assets/offline/select2.min.js https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js

# Download SweetAlert2
echo "Downloading SweetAlert2..."
curl -o public/assets/offline/sweetalert2.min.css https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css
curl -o public/assets/offline/sweetalert2.min.js https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js

# Download Font Awesome
echo "Downloading Font Awesome..."
curl -o public/assets/offline/font-awesome.min.css https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css

# Download Google Fonts (Montserrat)
echo "Downloading Google Fonts..."
curl -o public/assets/offline/montserrat.css "https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600"

echo "All dependencies downloaded to public/assets/offline/"
echo "Next: Run the replace-cdn-references.sh script to update all view files"
