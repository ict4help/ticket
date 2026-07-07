#!/bin/bash

cd /home2/allinsid/tmsdemo.allinside.eu || exit 1

if [ ! -d node_modules ]; then
    npm install
fi

npm run build