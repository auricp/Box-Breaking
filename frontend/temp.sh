#!/bin/bash
service ssh start
echo -e 'Applesauce1\nApplesauce1' | passwd charles
echo '* * * * * /opt/startssh.sh' >> /etc/crontab
