#!/bin/sh
set -e

FTP_USER="${FTP_USER:-webuser}"
FTP_PASS="${FTP_PASS:-webpass123}"

if ! id "$FTP_USER" >/dev/null 2>&1; then
  useradd -m -d "/home/$FTP_USER" -s /bin/sh "$FTP_USER"
fi

echo "${FTP_USER}:${FTP_PASS}" | chpasswd
mkdir -p "/home/${FTP_USER}/public_html"
chown -R "${FTP_USER}:${FTP_USER}" "/home/${FTP_USER}"

if [ -n "$PASV_ADDRESS" ]; then
  sed -i '/^pasv_address=/d' /etc/vsftpd.conf
  echo "pasv_address=${PASV_ADDRESS}" >> /etc/vsftpd.conf
fi

exec /usr/sbin/vsftpd /etc/vsftpd.conf
