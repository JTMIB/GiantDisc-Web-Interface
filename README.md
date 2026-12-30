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




















As of Ubuntu Server 24.04, additional adjustments are required to allow Apache 2 to execute the `eject` and `ps` commands.

To do this, create or edit the file `/etc/systemd/system/apache2.service.d/override.conf` and add the following lines:

[Service]

PrivateDevices=false
ProtectSystem=false

DeviceAllow=/dev/sr0 rwm
DeviceAllow=/dev/sr1 rwm

ProtectProc=default
ProcSubset=all
MemoryDenyWriteExecute=false


Once the permissions have been set, the next step is to install Perl:

apt-get install perl
a2enmod cgid
systemctl restart apache2

After that, the file music.pl simply needs to be copied from /var/www/html/music to /usr/lib/cgi-bin:

cd /var/www/html/music
cp music.pl /usr/lib/cgi-bin/music.pl
chmod 755 /usr/lib/cgi-bin/music.pl

Since only the red crosses for the php.ini are visible now, a few adjustments need to be made to that file. To do this, I switch to the `/etc/php/8.5/apache2` directory and edit the `php.ini` file using `vi`. The directory path will differ if you are using a different PHP version, and you are, of course, welcome to use a different editor if you prefer.

I am changing the following lines in the php.ini file:

upload_max_filesize = 150M
max_file_uploads = 50
post_max_size = 600M
max_execution_time = 90

The upload parameters are intended for uploading audio files. If you expect larger files, you can of course enter higher values ​​here. Then, finish by restarting Apache:

systemctl restart apache2

The GiantDisc web interface should now be fully functional. The only potential sticking point is accessing the CD drive. You may need to go to the "Options" – "Settings" menu to select the desired CD/DVD drive. The default setting, `/dev/cdrom`, should suffice. I personally use a retired Esprimo Q900 with a built-in CD/DVD drive; however, these drives tend to age quickly and often become unsuitable for ripping audio CDs. For this reason, I use an external USB CD/DVD drive. In my case, I use `/dev/sr1`.

-----------------------------------------------------------------------------------

I have included two buttons to allow the albums or playlists to be played.
The first button generates M3U files. The second button generates XSPF files. To ensure the Firefox browser knows how to handle them, two additional entries must be added under Settings > Applications.
On my system, M3U files launch the foobar2000 player, while XSPF files launch VLC. In principle, it is also possible to use other players.
In other browsers and on other systems, the settings are tucked away in different places. It would be boring if everything were uniform, after all.

-----------------------------------------------------------------------------------

Backing up data from the GiantDisc web interface

When performing a backup, it is important to back up both the scripts and the underlying directories. The directories 00, 01, and 02—which contain the music and cover art files—are particularly important. The database is another crucial element; this is why the installation of phpMyAdmin was originally so important. I have since integrated a few scripts into the options menu that allow you to create a database dump with a single click. Restoring a backup is now just as quick. This feature is especially useful when migrating to new hardware.

As a side note:
Back when I was using openSUSE, I used MySQLDumper to create a full backup with a single click and restore an earlier database state just as easily. Unfortunately, however, MySQLDumper is no longer being developed, so it cannot be used with PHP8 and MariaDB.

-----------------------------------------------------------------------------------

Adjust partition

Anyone who has successfully installed Ubuntu might wonder where all the hard drive capacity has gone. If you do not adjust the partition during installation, a large portion of the drive remains unused. However, this can be changed later. To get an overview, enter the following command:

vgdisplay

The relevant figures are then Alloc PE / Size for the partition size currently in use
and Free PE / Size for the capacity not yet in use.

To get a more detailed overview of the volume group currently in use, you can enter this command:

lvdisplay

If you wish to assign the full capacity of the disk to this volume group, two commands are required:

lvextend -l +100%FREE /dev/ubuntu-vg/ubuntu-lv
resize2fs /dev/mapper/ubuntu--vg-ubuntu--lv

-----------------------------------------------------------------------------------

Legacy hardware

Since I use somewhat older hardware, problems arise when the kernel updates over time. Ubuntu usually performs these updates or upgrades silently in the background. In most cases, this causes no issues. However, every now and then, such an upgrade leads to a "kernel panic" upon rebooting. You are lucky if you still have a working kernel available in the boot menu. If that is not the case, you are in a really tight spot. To prevent this, you need to edit the file `20auto-upgrades` in the `/etc/apt/apt.conf.d` directory. Here is what the file looks like on my system:

APT::Periodic::Update-Package-Lists "0";
APT::Periodic::Unattended-Upgrade "0";

Note: Upgrades are generally important. This measure only makes sense for older hardware that is not supported by newer kernels.

Another sensible measure to prevent data loss is regularly backing up the system drive. I use Macrium Reflect for this purpose. Alternatively, you could of course use Acronis.

As an alternative to the measure described here for preventing a kernel update, there are now other ways to block package and kernel updates.

-----------------------------------------------------------------------------------

Shutting down the server via the browser

To grant the web server permission to shut down the machine,
a line must be added to /etc/sudoers. The easiest way to do this is using nano.
sudo visudo
and then at the end of the file
www-data ALL=(ALL) NOPASSWD: /usr/sbin/shutdown
register.

Damit das Script beim Systemstart mit hochläuft:
sudo nano /etc/systemd/system/shutdown_server.service
and paste this content:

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

Automatic startup of the script

sudo systemctl daemon-reload
sudo systemctl enable shutdown_server.service
sudo systemctl start shutdown_server.service
-----------------------------------------------------------------------------------
