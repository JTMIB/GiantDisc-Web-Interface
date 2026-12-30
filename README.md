## Introduction
The GiantDisc Web Interface is the successor to the GiantDisc jukebox created by Rolf Brugger in 2003.
I have continued the project on the web server side and am currently developing it further for Ubuntu Server 26.04.

What can you do with the GiantDisc web interface?

- Import almost any audio CD; cdparanoia can even rip damaged CDs
- Encode to MP3, OGG, FLAC, OPUS, or M4A
- Archive in a MariaDB (formerly MySQL) database
- Store and display lyrics
- Store album cover art
- Assign a 0- to 5-star rating to albums for filtering within the "All Albums" view
- One-click database backup and recovery
- Über Optionen / Einstellungen - kann man derzeit zwischen zwei Sprachen wählen
- Über Optionen / Einstellungen lässt sich auch der bevorzugte Codec, das Einlesegerät und die Hintergrundfarbe einstellen

The original instructions can be found here:
https://thoens.de/?Bastelkiste___GiantDisc-Web-Interface

-----------------------------------------------------------------------------------
## Einleitung
Beim GiantDisc Web Interface handelt es sich um die Weiterführung
der GiantDisc Jukebox von Rolf Brugger aus dem Jahre 2003.
Ich habe dieses Projekt auf Webserver-Seite weitergeführt
und aktuell für Ubuntu-Server 26.04 weiter entwickelt.

Was kann man GiantDisc Web Interface tun:

- Einlesen von fast allen Audio-CD / cdparanoia kann auch beschädigte CD's rippen
- Codieren in MP3, OGG, FLAC, OPUS, M4A
- Archivieren in einer Maria-DB (früher MySQL)
- Musiktexte hinterlegen und anzeigen
- CD-Cover für ein Album hinterlegen
- 0 bis 5 Sternchen für ein Album vergeben um in "Alle Alben" danach zu selektieren
- Datenbank Backup und Recover per Mausklick
- You can currently choose between two languages ​​via Options / Settings.
- The preferred codec, the input device, and the background color can also be set via Options / Settings.

Die orginale Anleitung findet man hier:
https://thoens.de/?Bastelkiste___GiantDisc-Web-Interface

-----------------------------------------------------------------------------------
## Lizenz & Credits

This project is licensed as open-source software under the **GNU General Public License, Version 3 (GPLv3)**. The full license text can be found in the `LICENSE` file.

### Credits & Acknowledgments
* **Modernization & Expansion:** I completely redeveloped the import and encoding scripts, as well as the adaptations for modern PHP and database versions.
* **Core Structure:** The web interface's basic structure is based on the original GiantDisc interface by **Rolf Brugger**.
* **Metadata Analysis:** The **getID3()** library by James Heinrich is used to read audio tags (integrated in its original form under the GPL).
  
-----------------------------------------------------------------------------------
## Lizenz & Credits

Dieses Projekt ist als Open-Source-Software unter der **GNU General Public License, Version 3 (GPLv3)** lizenziert. Der vollständige Lizenztext befindet sich in der Datei `LICENSE`.

### Credits & Danksagungen
* **Modernisierung & Erweiterung:** Die Einlese- und Codier-Skripte sowie die Anpassungen an moderne PHP- und Datenbank-Versionen wurden komplett von mir neu entwickelt.
* **Basisstruktur:** Das Web-Interface basiert in seiner Grundstruktur auf dem originalen GiantDisc-Interface von **Rolf Brugger**.
* **Metadaten-Analyse:** Für das Auslesen der Audio-Tags wird die Bibliothek **getID3()** von James Heinrich verwendet (integriert im Originalzustand unter der GPL).
  
-----------------------------------------------------------------------------------
## Instructions - Step by Step

Following the initial installation, the activation of SSH, and the setting of a root password (sudo passwd root), you will need the server's IP address—unless a static IP was already assigned during installation. This address is required in order to connect via PuTTY.

`ip addr show`

After that, the installation is first brought up to date:

```apache
apt update
apt upgrade
```

Next, the web server is installed:

```apache
apt install -y apache2 apache2-utils
systemctl status apache2
apache2 -v

ufw app list
ufw allow 'Apache'
ufw status

hostname -I
```

For the initial test, you can now enter the web server's IP address into your browser, and you should see the default page displayed.

-----------------------------------------------------------------------------------
## Anleitung - Schritt für Schritt

Nach der Grundinstallation, dem Aktivieren von SSH und dem Vergeben eines root-Passwortes (sudo passwd root), wird die IP-Adresse des Servers benötigt, falls sie nicht schon bei der Installation statisch vergeben wurde. Nötig ist die Adresse, um sich per Putty zu verbinden.

`ip addr show`

Danach wird die Installation erstmal auf den neusten Stand gebracht:

```apache
apt update
apt upgrade
```

Als nächstes wird der Webserver installiert:

```apache
apt install -y apache2 apache2-utils
systemctl status apache2
apache2 -v

ufw app list
ufw allow 'Apache'
ufw status

hostname -I
```

Für den ersten Test, kann man jetzt die IP-Adresse des Webservers im Browser eingeben und sollte die Default Page angezeigt bekommen.

-----------------------------------------------------------------------------------
## Next up is MariaDB:

```apache
apt install mariadb-server mariadb-client
systemctl status mariadb
mariadb --version
mysql_secure_installation
```

Once this has been done, you can turn your attention to PHP:

```apache
sudo apt install php php-cli
sudo apt install php-mysql php-xml php-curl php-zip php-mbstring
sudo apt install libapache2-mod-php
sudo systemctl restart apache2
php --version
```

If you have multiple PHP versions installed, you can switch between the different versions using
`update-alternatives --config php`

To ensure I can view the database via a browser—and, if necessary, manipulate it as well—I have also installed phpMyAdmin:

For this, you will first need unzip:

`apt install unzip`

```apache
wget https://www.phpmyadmin.net/downloads/phpMyAdmin-latest-all-languages.zip -O phpmyadmin.zip
unzip phpmyadmin.zip
rm phpmyadmin.zip
mv phpMyAdmin-*-all-languages phpmyadmin
chmod -R 0755 phpmyadmin
```

Create file:
`vi /etc/apache2/conf-available/phpmyadmin.conf`

Insert this content:
```apache
# phpMyAdmin Apache configuration

Alias /phpMyAdmin /usr/share/phpmyadmin

<Directory /usr/share/phpmyadmin>
    Options SymLinksIfOwnerMatch
    DirectoryIndex index.php
</Directory>

# Disallow web access to directories that don't need it
<Directory /usr/share/phpmyadmin/templates>
    Require all denied
</Directory>
<Directory /usr/share/phpmyadmin/libraries>
    Require all denied
</Directory>
<Directory /usr/share/phpmyadmin/setup/lib>
    Require all denied
</Directory>
```
Then enter a few more commands:

```apache
a2enconf phpmyadmin
mkdir /usr/share/phpmyadmin
cp -R phpmyadmin /usr/share/
mkdir /usr/share/phpmyadmin/tmp/
chown -R www-data:www-data /usr/share/phpmyadmin/tmp/
```

Now, restart the web server:

`systemctl restart apache2`

If you now enter the IP address followed by /phpMyAdmin into your browser, you should see the phpMyAdmin login page.

The next few commands deal with setting up access for the database.

```apache
mysql -u root
UPDATE mysql.user SET plugin = 'mysql_native_password' WHERE user = 'root' AND plugin = 'unix_socket';
FLUSH PRIVILEGES;
exit
```

Set a password for the root user in MySQL:
`mysql -u root -p`

Create an 'admin' user for phpMyAdmin:
```apache
create user admin@localhost identified by 'geheim';
grant all privileges on *.* to admin@localhost with grant option;
flush privileges;
exit;
```

You can now use this user to log in to the phpMyAdmin page.

The next step is to move the scripts onto the web server.
To do this, I switch to the web server's document root directory using `cd /var/www/html/`.
A new folder named `music` is created using `mkdir music`, followed by `chmod 777 music`.
The contents of the ZIP archive are then copied into this folder using WinSCP.
Finally, the necessary permissions are set by running the commands `chmod 777 -R music` and `chown nobody:nogroup -R music`.

Now, let’s move on to the database; for this, I will switch to the following directory: /var/www/html/music/database
After that, enter the following commands, one line at a time:

```apache
mysql -u root -p
insert Password
DROP DATABASE IF EXISTS GiantDisc;
CREATE DATABASE GiantDisc;
use GiantDisc;
CREATE USER 'music'@'localhost' IDENTIFIED BY 'music';
select * from mysql.user;
GRANT ALL PRIVILEGES ON GiantDisc . * TO 'music'@'localhost';
FLUSH PRIVILEGES;
Exit
```

And the following command is used to create the database tables:
`mysql -u root -p < create-tables.mysql`

From now on, it should be possible to access the first page of the GiantDisc web interface by going to http://ipaddress/music.

Although a large number of errors are still listed here, they will be resolved one by one in the coming steps.

-----------------------------------------------------------------------------------
## Dann kommt die MariaDB dran:

```apache
apt install mariadb-server mariadb-client
systemctl status mariadb
mariadb --version
mysql_secure_installation
```

Ist dies geschehen, kann man sich um PHP kümmern:

```apache
sudo apt install php php-cli
sudo apt install php-mysql php-xml php-curl php-zip php-mbstring
sudo apt install libapache2-mod-php
sudo systemctl restart apache2
php --version
```

Wer mehrere PHP-Versionen installiert hat, der kann mit
`update-alternatives --config php`
zwischen den unterschiedlichen Versionen wechseln.

Damit ich die Datenbank per Browser anschauen und im Zweifelsfall auch manipulieren kann, habe ich noch phpMyAdmin installiert:

Dafür wird vorher noch unzip benötigt:

`apt install unzip`

```apache
wget https://www.phpmyadmin.net/downloads/phpMyAdmin-latest-all-languages.zip -O phpmyadmin.zip
unzip phpmyadmin.zip
rm phpmyadmin.zip
mv phpMyAdmin-*-all-languages phpmyadmin
chmod -R 0755 phpmyadmin
```

Datei erstellen:
`vi /etc/apache2/conf-available/phpmyadmin.conf`

Diesen Inhalt einfügen:
```apache
# phpMyAdmin Apache configuration

Alias /phpMyAdmin /usr/share/phpmyadmin

<Directory /usr/share/phpmyadmin>
    Options SymLinksIfOwnerMatch
    DirectoryIndex index.php
</Directory>

# Disallow web access to directories that don't need it
<Directory /usr/share/phpmyadmin/templates>
    Require all denied
</Directory>
<Directory /usr/share/phpmyadmin/libraries>
    Require all denied
</Directory>
<Directory /usr/share/phpmyadmin/setup/lib>
    Require all denied
</Directory>
```
Dann noch ein paar Befehle eingeben:

```apache
a2enconf phpmyadmin
mkdir /usr/share/phpmyadmin
cp -R phpmyadmin /usr/share/
mkdir /usr/share/phpmyadmin/tmp/
chown -R www-data:www-data /usr/share/phpmyadmin/tmp/
```

Jetzt noch den Webserver neu starten:

`systemctl restart apache2`

Wenn man jetzt im Browser die IP-Adresse gefolgt von einem /phpMyAdmin eingibt, sollte man schon mal die Anmeldeseite von phpMyAdmin zu sehen bekommen.

In den nächste Befehlen geht es um das Einrichten der Zugänge für die Datenbank.

```apache
mysql -u root
UPDATE mysql.user SET plugin = 'mysql_native_password' WHERE user = 'root' AND plugin = 'unix_socket';
FLUSH PRIVILEGES;
exit
```

Kennwort auf mysql für root vergeben:
`mysql -u root -p`

User admin für phpmyadmin anlegen:
```apache
create user admin@localhost identified by 'geheim';
grant all privileges on *.* to admin@localhost with grant option;
flush privileges;
exit;
```

Mit diesem User kann man sich jetzt auf der phpMyAdmin-Seite anmelden.

Im nächsten Schritt geht es darum die Scripte auf den Webserver zu bringen.
Dazu wechsle ich mit cd /var/www/html/ in das Webserver-document-root-Verzeichnis.
Es wird mit mkdir music ein neuer Ordner erstellt. Danach: chmod 777 music.
In diesen Ordner wird der Inhalt des ZIP-Archivs per WinSCP hineinkopiert.
Danach mit den Befehlen chmod 777 -R music und chown nobody:nogroup -R music die nötigen Berechtigungen setzen.

Nun geht es um die Datenbank und ich wechsle dafür in das
Verzeichnis: /var/www/html/music/database
Danach sind Zeile für Zeile folgende Befehle einzugeben:

```apache
mysql -u root -p
Passwort eingeben
DROP DATABASE IF EXISTS GiantDisc;
CREATE DATABASE GiantDisc;
use GiantDisc;
CREATE USER 'music'@'localhost' IDENTIFIED BY 'music';
select * from mysql.user;
GRANT ALL PRIVILEGES ON GiantDisc . * TO 'music'@'localhost';
FLUSH PRIVILEGES;
Exit
```

Und mit dem folgenden Befehl werden die Datenbanktabellen erstellt:
`mysql -u root -p < create-tables.mysql`

Ab jetzt sollte es möglich sein per http://ipadresse/music die erste Seite vom GiantDisc-Webinterface angezeigt zu bekommen.

Hier sind zwar noch jede Menge Fehler aufgelistet, die werden in den nächsten Schritten aber Stück für Stück beseitigt.

-----------------------------------------------------------------------------------
## Third-party software

Although a large number of errors are still listed here, they will be resolved one by one in the coming steps.
```apache
apt install cdparanoia
apt install cdda2wav
apt install lame
apt install vorbis-tools
apt install flac
apt install cdtool
apt install mp3info
apt install cd-discid
apt install opus-tool
apt install ffmpeg
```

Next, change to the /usr/bin directory. Once there, execute the following commands to ensure that the system user www-data is permitted to launch the programs:
```apache
chmod +s cdparanoia
chmod +s cdda2wav
chmod +s lame
chmod +s oggenc
chmod +s cd-discid
chmod +s metaflac
chmod +s eject
chmod +s opusenc
chmod +s mp3info
chmod +s chmod
chmod +s chown
chmod +s ffmpeg
```

As of Ubuntu Server 24.04, additional adjustments are required to allow the execution of `eject` as well as the `ps` command by Apache 2.

To do this, create or edit the file /etc/systemd/system/apache2.service.d/override.conf and add the following lines:
```apache
[Service]

PrivateDevices=false
ProtectSystem=false

DeviceAllow=/dev/sr0 rwm
DeviceAllow=/dev/sr1 rwm

ProtectProc=default
ProcSubset=all

MemoryDenyWriteExecute=false
```

Once the permissions have been set, the next step is to install Perl:
```apache
apt-get install perl
a2enmod cgid
systemctl restart apache2
```

After that, all that remains is to copy the file music.pl from /var/www/html/music to /usr/lib/cgi-bin:
```apache
cd /var/www/html/music
cp music.pl /usr/lib/cgi-bin/music.pl
chmod 755 /usr/lib/cgi-bin/music.pl
```

Since only the red crosses remain visible for the `php.ini` file, a few adjustments need to be made to it. To do this, I will navigate to the `/etc/php/8.5/apache2` directory and edit the `php.ini` file using `vi`. Note that the directory path will differ if you are using a different version of PHP, and you are, of course, free to use a different text editor if you prefer.

In the php.ini file, I change the following lines:
```apache
upload_max_filesize = 150M
max_file_uploads = 50
post_max_size = 600M
max_execution_time = 90
```

The upload parameters are intended for the uploading of audio files. If you anticipate larger files, you can, of course, enter higher values ​​here. Afterward, complete the process by restarting Apache:
`systemctl restart apache2`

The GiantDisc web interface should now be functional. The only potential sticking point is accessing the CD drive. You may need to go to the menu and select "Options" – "Settings," where you can choose the desired CD/DVD drive. In most cases, the default `/dev/cdrom` should suffice. Personally, I use an old Esprimo Q900 with a built-in CD/DVD drive; however, these drives tend to age quite quickly and often become unsuitable for reading audio CDs. For this reason, I use an external USB CD/DVD drive, for which I have set the path to `/dev/sr1`.

-----------------------------------------------------------------------------------
## Software von Drittanbietern

Dazu wird jetzt einfach die "Erforderliche Software von Drittanbietern" mit den folgenden Befehlen installiert:
```apache
apt install cdparanoia
apt install cdda2wav
apt install lame
apt install vorbis-tools
apt install flac
apt install cdtool
apt install mp3info
apt install cd-discid
apt install opus-tool
apt install ffmpeg
```

Als nächstes wird in das Verzeichnis /usr/bin gewechselt. Dort angekommen werden folgende Befehle ausgeführt, damit der System-User www-data die Programme auch starten darf:
```apache
chmod +s cdparanoia
chmod +s cdda2wav
chmod +s lame
chmod +s oggenc
chmod +s cd-discid
chmod +s metaflac
chmod +s eject
chmod +s opusenc
chmod +s mp3info
chmod +s chmod
chmod +s chown
chmod +s ffmpeg
```

Seit Ubuntu-Server 24.04 sind noch weitere Ergänzungen nötig, damit eject und auch der Befehl ps von Apache 2 ausgeführt werden darf.

Dazu ist die Datei /etc/systemd/system/apache2.service.d/override.conf zu erstellen/bearbeiten und mit folgenden Zeilen zu versehen:
```apache
[Service]

PrivateDevices=false
ProtectSystem=false

DeviceAllow=/dev/sr0 rwm
DeviceAllow=/dev/sr1 rwm

ProtectProc=default
ProcSubset=all

MemoryDenyWriteExecute=false
```

Sind die Berechtigungen gesetzt, dann wird als nächstes Perl installiert:
```apache
apt-get install perl
a2enmod cgid
systemctl restart apache2
```

Danach muss nur noch die Datei music.pl aus /var/www/html/music nach /usr/lib/cgi-bin kopiert werden:
```apache
cd /var/www/html/music
cp music.pl /usr/lib/cgi-bin/music.pl
chmod 755 /usr/lib/cgi-bin/music.pl
```

Da jetzt nur noch die roten Kreuzchen von der php.ini zu sehen sind, müssen an dieser noch ein paar Anpassungen durchgeführt werden. Dazu wechsle ich in das Verzeichnis /etc/php/8.5/apache2 und bearbeite mit vi die php.ini. Bei einer anderern PHP-Version wird sich auch das Verzeichnis ändern und wer mit einem anderen Editor arbeiten möchte, der darf dieses selbstverständlich gerne tun.

In der php.ini ändere ich folgende Zeilen:
```apache
upload_max_filesize = 150M
max_file_uploads = 50
post_max_size = 600M
max_execution_time = 90
```

Die Parameter für Upload sind für ein Upload von Audiodateien gedacht. Wer größere Dateien erwartet, der darf hier natürlich auch größere Werte eintragen. Danach mit einem Neustart von Apache abschließen:
`systemctl restart apache2`

Jetzt sollte das GiantDisc-Web-Interface funktionsfähig sein. Die einzige Ecke, an der es noch klemmen kann, ist das Ansprechen des CD-Laufwerks. Hier kann es sein, dass man über das Menü Optionen – Einstellungen. Dort angekommen, kann man das gewünschte CD/DVD-Laufwerk auswählen. Als Standard sollte /ev/cdrom ausreichen. Ich selbst setze ja einen ausgedienten Esprimo Q900 mit eingebautem CD/DVD-Laufwerk ein. Diese Laufwerke altern aber recht schnell und sind somit nicht mehr zum Einlesen von Audio-CDs zu gebrauchen. Deshalb setze ich ein externes CD/DVD-Laufwerk per USB ein. In diesem Fall setze ich /dev/sr1 ein.

-----------------------------------------------------------------------------------
## Backing up data from the GiantDisc web interface

When performing a backup, it is important to back up both the scripts and the underlying directories. The directories 00, 01, and 02—which contain the music and cover art files—are particularly important. The database is another crucial element; this is why the installation of phpMyAdmin was originally so important. I have since integrated a few scripts into the options menu that allow you to create a database dump with a single click. Restoring a backup is now just as quick. This feature is especially useful when migrating to new hardware.

As a side note:
Back when I was using openSUSE, I used MySQLDumper to create a full backup with a single click and restore an earlier database state just as easily. Unfortunately, however, MySQLDumper is no longer being developed, so it cannot be used with PHP8 and MariaDB.

-----------------------------------------------------------------------------------
## Die Sicherung der Daten vom GiantDisc-Web-Interface

Bei einer Sicherung ist es wichtig, dass die Scripte und die darunter liegenden Verzeichnisse gesichert werden. Besonders wichtig sind die Verzeichnisse 00 und 01 und 02 in denen die Musikdateien und die Coverdateien liegen. Der weitere wichtige Punkt ist die Datenbank. Deshalb war ursprünglich die Installation von phpMyAdmin so wichtig. Inzwischen habe ich unter Optionen ein paar Scripte integriert, um per Mausklick einen Datenbankdump zu erstellen. Genauso schnell ist es inzwischen auch möglich eine Backup wieder einzuspielen. Diese Möglichkeit ist besonders dann interessant, wenn man die Hardware migriert.

So nebenbei:
Zu der Zeit als ich noch openSuSE verwendet hatte, habe ich MySQLDumper verwendet um mit einem Mausklick ein vollständiges Backup zu erstellen und mit einem Mausklick einen älteren Datenbankzustand wieder herzustellen. Nur leider wird MySQLDumper nicht mehr weiter entwickelt und ist somit unter PHP8 und Maria-DB nicht verwendbar.

-----------------------------------------------------------------------------------
## Adjust partition

Anyone who has successfully installed Ubuntu might wonder where all the hard drive capacity has gone. If you do not adjust the partition during installation, a large portion of the drive remains unused. However, this can be changed later. To get an overview, enter the following command:

`vgdisplay`

The relevant figures are then Alloc PE / Size for the partition size currently in use
and Free PE / Size for the capacity not yet in use.

To get a more detailed overview of the volume group currently in use, you can enter this command:

`lvdisplay`

If you wish to assign the full capacity of the disk to this volume group, two commands are required:
```apache
lvextend -l +100%FREE /dev/ubuntu-vg/ubuntu-lv
resize2fs /dev/mapper/ubuntu--vg-ubuntu--lv
```

-----------------------------------------------------------------------------------
## Partition anpassen

Wer eine Ubuntu Installtion erfolgreich durchgeführt hat, der wird sich wundern, wo denn die ganze Festplattenkapazität geblieben ist. Denn wenn man die Partion wärend der Installation nicht anpasst, dann wird ein großer Teil der Platte ungenutzt bleiben. Die lässt sich aber nachträglich ändern. Um einen Überblick zu bekommen gibt man folgenden Befehl ein:

`vgdisplay`

Die interessanten Angaben sind dann Alloc PE / Size für die bisher genutze Partitionsgröße
und Free PE / Size für die bisher nicht genutzte Kapazität.

Um einen genaueren Überblick über die bisher genutzte Volum-Gruppe zu bekommen kann man diesen Befehl eingeben:

`lvdisplay`

Möchte man die vollständige Kapazität seine Platte dieser Volum-Gruppe zuweisen, sind dann zwei Befehle notwendig:
```apache
lvextend -l +100%FREE /dev/ubuntu-vg/ubuntu-lv
resize2fs /dev/mapper/ubuntu--vg-ubuntu--lv
```

-----------------------------------------------------------------------------------
## Legacy hardware

Since I use somewhat older hardware, problems arise when the kernel updates over time. Ubuntu usually performs these updates or upgrades silently in the background. In most cases, this causes no issues. However, every now and then, such an upgrade leads to a "kernel panic" upon rebooting. You are lucky if you still have a working kernel available in the boot menu. If that is not the case, you are in a really tight spot. To prevent this, you need to edit the file `20auto-upgrades` in the `/etc/apt/apt.conf.d` directory. Here is what the file looks like on my system:
```apache
APT::Periodic::Update-Package-Lists "0";
APT::Periodic::Unattended-Upgrade "0";
```

Note: Upgrades are generally important. This measure only makes sense for older hardware that is not supported by newer kernels.

Another sensible measure to prevent data loss is regularly backing up the system drive. I use Macrium Reflect for this purpose. Alternatively, you could of course use Acronis.

As an alternative to the measure described here for preventing a kernel update, there are now other ways to block package and kernel updates.

----------------------------------------------------------------------------------
## Alte Hardware

Da ich bei mir etwas ältere Hardware einsetze, führt dies zu Problemen, wenn sich der Kernel mit der Zeit updatet. Diese Update oder Upgrades führt Ubuntu meist unbemerkt im Hintergrund durch. In den meisten Fällen ist dies auch unproblematisch. Hin und wieder kommt es aber vor, dass ein solches Upgrade bei einem Neustart zu einem "Kernel panic" führt. Man kann sich glücklich schätzen, wenn man noch in der Auswahl einen funktionierenden Kernel hat. Ist dies nicht mehr der Fall, dann steht mal wirklich blöd da. Um dies zu verhindern, muss man im Verzeichnis /etc/apt/apt.conf.d die Datei 20auto-upgrades bearbeiten. Bei mir sieht der Inhalt der Datei dann wie folgt aus:
```apache
APT::Periodic::Update-Package-Lists "0";
APT::Periodic::Unattended-Upgrade "0";
```

Hinweis: Upgrade sind grundsätzlich wichtig. Diese Maßnahme macht nur bei älterer Hardware Sinn, die von neueren Kernel nicht unterstützt werden.

Eine weitere sinnvolle Maßnahme um Datenverlust vorzubeugen sind regelmäße Sicherungen der Systemplatte. Dazu setze ich Macrium Reflect ein. Alternativ kann man natürlich auch Acronis einsetzen.

Alternativ zu der hier beschriebenen Maßnahme ein Kernel-Update zu verhindern, gibt es inzwischen auch andere Möglichkeiten Paket- und Kernel-Updates zu blockieren.

-----------------------------------------------------------------------------------
## Shutting down the server via the browser

To grant the web server permission to shut down the machine,
a line must be added to /etc/sudoers. The easiest way to do this is using nano.
sudo visudo
and then at the end of the file
www-data ALL=(ALL) NOPASSWD: /usr/sbin/shutdown
register.

To ensure the script runs automatically at system startup:
sudo nano /etc/systemd/system/shutdown_server.service
and paste this content:
```apache
[Unit]
Description=Automatischer Start des Python Skripts
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/html/music
ExecStart=/usr/bin/python3 /var/www/html/music/shutdown_server.py
Restart=always

[Install]
WantedBy=multi-user.target
```

Automatic startup of the script
```apache
sudo systemctl daemon-reload
sudo systemctl enable shutdown_server.service
sudo systemctl start shutdown_server.service
```

-----------------------------------------------------------------------------------
## Herunterfahren des Servers per Browser

Um dem Webserver das Recht geben, die Maschine herunter zu fahren,
muss eine Zeile in die /etc/sudoers eingetragen werden. Am Einfachsten geht dies mit nano.
sudo visudo
und dann am Ende der Datei
www-data ALL=(ALL) NOPASSWD: /usr/sbin/shutdown
eintragen.

Damit das Script beim Systemstart mit hochläuft:

sudo nano /etc/systemd/system/shutdown_server.service
und diesen Inhalt einfügen:
```apache
[Unit]
Description=Automatischer Start des Python Skripts
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/html/music
ExecStart=/usr/bin/python3 /var/www/html/music/shutdown_server.py
Restart=always

[Install]
WantedBy=multi-user.target
```

Automatisches Starten des Scripts
```apache
sudo systemctl daemon-reload
sudo systemctl enable shutdown_server.service
sudo systemctl start shutdown_server.service
```

-----------------------------------------------------------------------------------
