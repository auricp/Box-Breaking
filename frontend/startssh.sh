#!/bin/bash

if (( $(ps -ef | grep -v grep | grep ssh | wc -l) == 0 ))
then
    service start ssh
fi
