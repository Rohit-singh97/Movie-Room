#!/bin/bash
set -e

cd /home/runner/workspace/movie-room

# Start Reverb WebSocket server in background on port 8080
php artisan reverb:start --host=0.0.0.0 --port=8080 &
REVERB_PID=$!

# Start Laravel app on port 8000
php artisan serve --host=0.0.0.0 --port=8000

# Cleanup on exit
kill $REVERB_PID 2>/dev/null || true
