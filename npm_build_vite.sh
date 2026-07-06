#!/bin/bash

cd /home/USERNAME/public_html || exit 1

if [ ! -d node_modules ]; then
    npm install
fi

npm run build