#!/bin/bash

echo "🔧 Navicat Trial Reset Script for macOS"
echo "========================================"

# Kill Navicat processes
echo "📱 Stopping Navicat processes..."
killall "Navicat Premium" 2>/dev/null || echo "Navicat Premium not running"
killall "Navicat for MySQL" 2>/dev/null || echo "Navicat for MySQL not running"
killall "Navicat for PostgreSQL" 2>/dev/null || echo "Navicat for PostgreSQL not running"

# Remove application support files
echo "🗂️ Removing application support files..."
rm -rf ~/Library/Application\ Support/PremiumSoft\ CyberTech/Navicat* 2>/dev/null || echo "No Navicat app support files found"

# Remove preferences
echo "⚙️ Removing preferences..."
rm -rf ~/Library/Preferences/com.prect.Navicat* 2>/dev/null || echo "No Navicat preferences found"
rm -rf ~/Library/Preferences/com.prect.NavicatPremium* 2>/dev/null || echo "No Navicat Premium preferences found"

# Remove caches
echo "🗑️ Removing caches..."
rm -rf ~/Library/Caches/com.prect.Navicat* 2>/dev/null || echo "No Navicat caches found"

# Remove logs
echo "📝 Removing logs..."
rm -rf ~/Library/Logs/Navicat* 2>/dev/null || echo "No Navicat logs found"

# Remove from Applications (optional)
read -p "❓ Do you want to remove Navicat from Applications? (y/n): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo "📱 Removing from Applications..."
    sudo rm -rf /Applications/Navicat* 2>/dev/null || echo "No Navicat in Applications found"
fi

# Remove keychain entries
echo "🔐 Removing keychain entries..."
security delete-generic-password -s "Navicat" 2>/dev/null || echo "No Navicat keychain entries found"

echo "✅ Navicat trial reset completed!"
echo "🔄 Please restart your Mac for best results"
echo "📥 You can now reinstall Navicat for a fresh trial" 