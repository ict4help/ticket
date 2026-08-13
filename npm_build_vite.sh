#!/bin/bash

cd /home2/user/domain || exit 1

if [ ! -d node_modules ]; then
    npm install
fi

npm run build