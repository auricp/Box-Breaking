FROM ubuntu:20.04
ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update -y
RUN apt-get upgrade -y
RUN apt-get install -y sudo
RUN apt-get install -y apache2 
RUN apt-get install -y php 
RUN apt-get install -y php-dev 
RUN apt-get install -y php-mysql 
RUN apt-get install -y libapache2-mod-php 
RUN apt-get install -y php-curl 
RUN apt-get install -y php-json 
RUN apt-get install -y php-common 
RUN apt-get install -y php-mbstring 
RUN apt-get install -y composer
RUN apt-get install -y software-properties-common
RUN apt-get install -y ssh
RUN rm -rfv /etc/apache2/sites-enabled/*.conf
RUN ln -s /etc/apache2/sites-available/slc.conf /etc/apache2/sites-enabled/slc.conf

## User Stuff
RUN useradd -ms /bin/bash charles
RUN useradd -ms /bin/bash test

RUN mkdir /home/charles/.ssh
RUN chmod 700 /home/charles/.ssh

RUN ssh-keygen -b 2048 -t rsa -f /home/charles/.ssh/id_rsa -q -N ""
RUN cat /home/charles/.ssh/id_rsa > /home/charles/.ssh/authorized_keys
RUN chmod 600 /home/charles/.ssh/id_rsa
RUN chmod 600 /home/charles/.ssh/authorized_keys
RUN chmod 644 /home/charles/.ssh/id_rsa.pub
RUN chown charles:charles /home/charles/.ssh/authorized_keys
RUN chown charles:charles /home/charles/.ssh/id_rsa
RUN chown charles:charles /home/charles/.ssh/id_rsa.pub
RUN chown -R charles:charles /var/www/html/

RUN mkdir /opt/backups
RUN echo "charles:Applesauce1" > /opt/backups/pw.txt.bak
RUN chmod +r /opt/backups/pw.txt.bak

## Extra stuffs
RUN echo "372299239-DS938482D72KL-8823" > /opt/license.txt
RUN echo -e "#!/bin/bash\necho 'Checking...'\necho 'Cache cleared.'" > /opt/cleancache.sh
RUN chmod +r /opt/license.txt
RUN chmod +x /opt/cleancache.sh

## Flags
RUN echo "ucsec{h3lL0_tH3r3!}" > /opt/backups/flag.txt.bak
RUN chmod +r /opt/backups/flag.txt.bak
RUN echo "ucsec{Y00_W3R3'N7_5upp053D_70_ph1nD_7H1s}" > /home/charles/flag.txt
RUN chmod +r /home/charles/flag.txt
RUN echo "ucsec{welc0ME_70_7he_d4N9Er-z0NE}" > /home/test/flag.txt
RUN chmod +r /home/test/flag.txt
RUN echo "ucsec{n0W_1_Am_r00t}" > /root/flag.txt
RUN chmod 700 /root/flag.txt


## Priv Esc
RUN chmod u+s /usr/bin/find

## Allow SSH
RUN apt-get install -y cron
ADD ./startssh.sh /opt
RUN chmod +x /opt/startssh.sh
ADD ./temp.sh /tmp
RUN chmod +x /tmp/temp.sh
RUN bash /tmp/temp.sh
RUN rm /tmp/temp.sh

CMD ["service", "ssh", "start"]
CMD ["apachectl","-D","FOREGROUND"]
RUN a2enmod rewrite
EXPOSE 22
EXPOSE 80
