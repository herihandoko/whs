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

# Create fonts directory
mkdir -p public/assets/offline/fonts

# Download Montserrat font files
echo "Downloading Montserrat font files..."
curl -o public/assets/offline/fonts/montserrat-italic-400.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9aX8.ttf"
curl -o public/assets/offline/fonts/montserrat-italic-500.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq5Z9aX8.ttf"
curl -o public/assets/offline/fonts/montserrat-italic-600.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq3p6aX8.ttf"
curl -o public/assets/offline/fonts/montserrat-normal-300.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCs16Ew-.ttf"
curl -o public/assets/offline/fonts/montserrat-normal-400.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCtr6Ew-.ttf"
curl -o public/assets/offline/fonts/montserrat-normal-500.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCtZ6Ew-.ttf"
curl -o public/assets/offline/fonts/montserrat-normal-600.ttf "https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCu170w-.ttf"

# Update CSS to use local font files
echo "Updating CSS to use local font files..."
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq6R9aX8.ttf|./fonts/montserrat-italic-400.ttf|g' public/assets/offline/montserrat.css
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq5Z9aX8.ttf|./fonts/montserrat-italic-500.ttf|g' public/assets/offline/montserrat.css
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUFjIg1_i6t8kCHKm459Wx7xQYXK0vOoz6jq3p6aX8.ttf|./fonts/montserrat-italic-600.ttf|g' public/assets/offline/montserrat.css
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCs16Ew-.ttf|./fonts/montserrat-normal-300.ttf|g' public/assets/offline/montserrat.css
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCtr6Ew-.ttf|./fonts/montserrat-normal-400.ttf|g' public/assets/offline/montserrat.css
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCtZ6Ew-.ttf|./fonts/montserrat-normal-500.ttf|g' public/assets/offline/montserrat.css
sed -i '' 's|https://fonts.gstatic.com/s/montserrat/v31/JTUHjIg1_i6t8kCHKm4532VJOt5-QNFgpCu170w-.ttf|./fonts/montserrat-normal-600.ttf|g' public/assets/offline/montserrat.css

# Download Chart.js
echo "Downloading Chart.js..."
curl -o public/assets/offline/chart.min.css https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css
curl -o public/assets/offline/chart.min.js https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js

# Download jQuery
echo "Downloading jQuery..."
curl -o public/assets/offline/jquery-3.6.0.min.js https://code.jquery.com/jquery-3.6.0.min.js
curl -o public/assets/offline/jquery-ui.min.js https://code.jquery.com/ui/1.13.2/jquery-ui.min.js
curl -o public/assets/offline/jquery-ui.css https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css

# Download Nunito font
echo "Downloading Nunito font..."
curl -o public/assets/offline/nunito.css "https://fonts.bunny.net/css?family=Nunito"
curl -o public/assets/offline/fonts/nunito-latin-400-normal.woff2 "https://fonts.bunny.net/nunito/files/nunito-latin-400-normal.woff2"
curl -o public/assets/offline/fonts/nunito-latin-400-normal.woff "https://fonts.bunny.net/nunito/files/nunito-latin-400-normal.woff"

# Update Nunito CSS to use local font files
echo "Updating Nunito CSS to use local font files..."
sed -i '' 's|https://fonts.bunny.net/nunito/files/nunito-latin-400-normal.woff2|./fonts/nunito-latin-400-normal.woff2|g' public/assets/offline/nunito.css
sed -i '' 's|https://fonts.bunny.net/nunito/files/nunito-latin-400-normal.woff|./fonts/nunito-latin-400-normal.woff|g' public/assets/offline/nunito.css

echo "All dependencies downloaded to public/assets/offline/"
echo "Next: Run the replace-cdn-references.sh script to update all view files"
