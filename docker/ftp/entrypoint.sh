#!/bin/sh
set -e

FTP_USER="${FTP_USER:-ironforge_ftp}"
FTP_PASS="${FTP_PASS:-IronForgeFtp2026}"

if ! getent group 1001 >/dev/null 2>&1; then
  groupadd -g 1001 "$FTP_USER"
fi

if ! id "$FTP_USER" >/dev/null 2>&1; then
  useradd -u 1001 -g 1001 -m -d "/home/$FTP_USER" -s /bin/sh "$FTP_USER"
fi

echo "${FTP_USER}:${FTP_PASS}" | chpasswd
mkdir -p "/home/${FTP_USER}/public_html"
chown -R 1001:1001 "/home/${FTP_USER}"

if [ -n "$PASV_ADDRESS" ]; then
  sed -i '/^pasv_address=/d' /etc/vsftpd.conf
  echo "pasv_address=${PASV_ADDRESS}" >> /etc/vsftpd.conf
fi

exec /usr/sbin/vsftpd /etc/vsftpd.conf
