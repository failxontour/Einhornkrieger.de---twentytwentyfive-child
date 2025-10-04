// lumo Skript 01.10.2025
/**
 * Audio‑Player‑Initialisierung
 * -------------------------------------------------
 * Wir warten, bis das Dokument fertig gebaut ist,
 * suchen dann das gewünschte <audio>-Element und
 * setzen die gewünschten Eigenschaften.
 */
document.addEventListener('DOMContentLoaded', function () {

    /* 1. Das Audio‑Element finden */
    // 1a) Wenn du die ID selbst vergibst (empfohlen):
    var audio = document.getElementById('anno1602ost');

    // 1b) Alternativ: das erste <audio> innerhalb einer <figure> mit einer bekannten Klasse
    // var audio = document.querySelector('.my-audio-wrapper audio');

    if (!audio) {
        console.warn('Audio‑Element nicht gefunden – bitte prüfe die ID/Klasse.');
        return;
    }

    /* 2. Lautstärke setzen (Wert zwischen 0.0 und 1.0) */
    audio.volume = 0.1;               // 10 % Lautstärke

    /* 3. Controls‑List‑Attribute setzen (Chrome‑Only) */
    // Diese Attribute funktionieren nur, wenn das Element bereits im DOM ist.
    // Sie müssen als Property gesetzt werden, nicht als HTML‑Attribut.
    audio.controlsList = 'nodownload noplaybackrate';

    /* 4. Optional: Autoplay verhindern, falls das Theme es einschaltet */
    audio.autoplay = true;

    if ('controlsList' in audio) { audio.controlsList = 'nodownload noplaybackrate'; }
});

document.addEventListener('DOMContentLoaded', function () {

var audio = document.getElementById('video');
video.controlsList = "noplaybackrate nodownload"
});