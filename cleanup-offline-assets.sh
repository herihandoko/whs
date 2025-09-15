#!/bin/bash

# Script untuk membersihkan assets offline
echo "Cleaning up offline assets..."

# Hapus folder assets offline
if [ -d "public/assets/offline" ]; then
    rm -rf public/assets/offline
    echo "Removed public/assets/offline directory"
else
    echo "No offline assets directory found"
fi

echo "Offline assets cleanup complete!"
