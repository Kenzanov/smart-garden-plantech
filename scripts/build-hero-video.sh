#!/usr/bin/env bash
set -euo pipefail

RAW_DIR="/home/fsociety/project-uts-s5/raw"
OUT_DIR="/home/fsociety/project-uts-s5/backend/public/videos"
IMG_DIR="/home/fsociety/project-uts-s5/backend/public/images"

START_1="${START_1:-0}"
START_2="${START_2:-0}"
START_3="${START_3:-0}"
START_4="${START_4:-0}"
LOOP_FADE="${LOOP_FADE:-0}"

if ! command -v ffmpeg &> /dev/null; then
    echo "Error: ffmpeg not found in PATH" >&2
    exit 1
fi

echo "ffmpeg version: $(ffmpeg -version | head -1)"

mkdir -p "$OUT_DIR" "$IMG_DIR"

TMP_DIR=$(mktemp -d)
trap 'rm -rf "$TMP_DIR"' EXIT

FILTER_NORMALIZE="scale=1920:1080:force_original_aspect_ratio=increase,crop=1920:1080,fps=30,setsar=1,format=yuv420p,eq=saturation=1.08:contrast=1.04"

for i in 1 2 3 4; do
    START_VAR="START_$i"
    START="${!START_VAR}"
    INPUT="${RAW_DIR}/0${i}.mp4.mp4"
    OUTPUT="${TMP_DIR}/clip_${i}.mp4"
    
    echo "Processing clip $i: $INPUT (start=${START}s)"
    
    ffmpeg -y -hide_banner -loglevel error \
        -ss "$START" -t 5 -i "$INPUT" \
        -an \
        -vf "$FILTER_NORMALIZE" \
        -c:v libx264 -crf 30 -preset medium \
        "$OUTPUT"
done

CONCAT_FILE="${TMP_DIR}/concat.txt"
for i in 1 2 3 4; do
    echo "file '${TMP_DIR}/clip_${i}.mp4'" >> "$CONCAT_FILE"
done

HERO_MP4="${OUT_DIR}/hero.mp4"
HERO_WEBM="${OUT_DIR}/hero.webm"
HERO_POSTER="${IMG_DIR}/hero.jpg"

if [ "$LOOP_FADE" = "1" ]; then
    echo "Concatenating with crossfade (LOOP_FADE=1)..."
    
    ffmpeg -y -hide_banner -loglevel error \
        -i "${TMP_DIR}/clip_1.mp4" -i "${TMP_DIR}/clip_2.mp4" -i "${TMP_DIR}/clip_3.mp4" -i "${TMP_DIR}/clip_4.mp4" \
        -filter_complex "
            [0:v][1:v]xfade=transition=fade:duration=0.5:offset=4.5[v01];
            [v01][2:v]xfade=transition=fade:duration=0.5:offset=9.5[v012];
            [v012][3:v]xfade=transition=fade:duration=0.5:offset=14.5[vout];
            [vout]trim=duration=20[final]
        " \
        -map "[final]" \
        -c:v libx264 -crf 30 -preset medium -movflags +faststart \
        -pix_fmt yuv420p \
        "$HERO_MP4"
else
    echo "Concatenating with hard cut..."
    
    ffmpeg -y -hide_banner -loglevel error \
        -f concat -safe 0 -i "$CONCAT_FILE" \
        -c:v libx264 -crf 30 -preset medium -movflags +faststart \
        -pix_fmt yuv420p \
        "$HERO_MP4"
fi

echo "Encoding WebM (VP9)..."
ffmpeg -y -hide_banner -loglevel error \
    -i "$HERO_MP4" \
    -an \
    -c:v libvpx-vp9 -crf 36 -b:v 0 \
    -pix_fmt yuv420p \
    "$HERO_WEBM"

echo "Extracting poster frame at 1s..."
ffmpeg -y -hide_banner -loglevel error \
    -ss 1 -i "$HERO_MP4" \
    -vframes 1 -q:v 2 \
    "$HERO_POSTER"

echo
echo "=== Output files ==="
ls -lh "$HERO_MP4" "$HERO_WEBM" "$HERO_POSTER"
echo
echo "Done."