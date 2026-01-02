<?php

 function youtubeEmbedUrl(?string $url): ?string
{
    if (!$url) return null;

    // format classique
    if (preg_match('~v=([^&]+)~', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    // format youtu.be
    if (preg_match('~youtu\.be/([^?]+)~', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    return null;
}


?>