#!/bin/sh
# Ülgen Yazılım — tema ve eklenti paketlerini üretir.
# Eklentinin kaynağı ulgen-yonetim/ klasörüdür; tema içine gömülü kopyası bu betikle güncellenir.
set -e
cd "$(dirname "$0")"
rm -rf ulgen-yazilim/inc/ulgen-yonetim
cp -r ulgen-yonetim ulgen-yazilim/inc/ulgen-yonetim
rm -f ulgen-yazilim.zip ulgen-yonetim.zip
zip -qr ulgen-yazilim.zip ulgen-yazilim -x '*.DS_Store'
zip -qr ulgen-yonetim.zip ulgen-yonetim -x '*.DS_Store'
echo "Hazır: ulgen-yazilim.zip (tema + gömülü eklenti), ulgen-yonetim.zip (bağımsız eklenti)"
