import os
import re
import requests
from urllib.parse import quote

# === CONFIGURATION ===
TMDB_API_KEY = "9959df035067f07c6558ecb731465399"  # ta clé TMDb
YOUTUBE_API_KEY = "AIzaSyDMSt0mX9R0gIBcJk6SzO-U1BkpHpk-JRg"  # <-- colle ta clé ici
SQL_INPUT_FILE = "bdItems_with_covers.sql"
SQL_OUTPUT_FILE = "bdItems_Final.sql"
MOVIE_COVER_DIR = "covers/movies"

# === FONCTIONS ===

def safe_filename(name):
    """Nettoie un nom de fichier."""
    return re.sub(r'[^a-zA-Z0-9_-]', '_', name)

def get_tmdb_poster_url(title, year):
    """Cherche l’affiche du film sur TMDb."""
    url = f"https://api.themoviedb.org/3/search/movie?api_key={TMDB_API_KEY}&query={quote(title)}&year={year}"
    r = requests.get(url).json()
    if r.get("results"):
        poster_path = r["results"][0].get("poster_path")
        if poster_path:
            return "https://image.tmdb.org/t/p/original" + poster_path
    return None

def download_image(url, path):
    """Télécharge une image si elle n’existe pas encore."""
    if not os.path.exists(path):
        try:
            img = requests.get(url, timeout=10)
            if img.status_code == 200:
                with open(path, "wb") as f:
                    f.write(img.content)
        except Exception:
            pass

def youtube_video_exists(video_id):
    """Vérifie si un lien YouTube est valide."""
    r = requests.get(f"https://www.googleapis.com/youtube/v3/videos?id={video_id}&key={YOUTUBE_API_KEY}&part=id")
    data = r.json()
    return bool(data.get("items"))

def search_youtube_trailer(title, year):
    """Cherche une bande-annonce sur YouTube via l’API."""
    query = f"{title} {year} official trailer"
    url = f"https://www.googleapis.com/youtube/v3/search?part=snippet&q={quote(query)}&type=video&key={YOUTUBE_API_KEY}&maxResults=1"
    r = requests.get(url).json()
    items = r.get("items", [])
    if items:
        video_id = items[0]["id"]["videoId"]
        return f"https://www.youtube.com/watch?v={video_id}"
    return None

# === LECTURE DU SQL ===
with open(SQL_INPUT_FILE, "r", encoding="utf-8") as f:
    sql = f.read()

# === EXTRACTION DES FILMS ===
film_pattern = re.compile(
    r"\((\d+),'([^']+)','','([^']*)',(\d+),[^,]*,[^,]*,[^,]*,[^,]*,[^,]*,'([^']*)','([^']*)',(\d+),(\d+),TRUE\)",
    re.UNICODE
)
films = film_pattern.findall(sql)

print(f"🎬 {len(films)} films trouvés")

os.makedirs(MOVIE_COVER_DIR, exist_ok=True)

updated_sql = sql

for film in films:
    film_id, title, tech, year, old_cover, old_trailer, duree, age = film

    print(f"\n▶️ {title} ({year})")

    # 🔹 1. Récupération ou téléchargement de l’affiche
    if "example" in old_cover:
        poster_url = get_tmdb_poster_url(title, year)
        if poster_url:
            filename = safe_filename(title) + ".jpg"
            local_path = os.path.join(MOVIE_COVER_DIR, filename)
            download_image(poster_url, local_path)
            updated_sql = updated_sql.replace(old_cover, local_path.replace("\\", "/"))
            print(f"  🖼️  Affiche téléchargée : {filename}")
        else:
            print("  ⚠️  Pas d'affiche trouvée sur TMDb")

    # 🔹 2. Vérification ou recherche de bande-annonce
    trailer_url = old_trailer
    if "youtube.com/watch" in old_trailer:
        video_id = old_trailer.split("v=")[-1]
        if not youtube_video_exists(video_id):
            trailer_url = None
            print("  ⚠️  Trailer existant non valide")
    else:
        trailer_url = None

    if not trailer_url:
        new_trailer = search_youtube_trailer(title, year)
        if new_trailer:
            updated_sql = updated_sql.replace(old_trailer, new_trailer)
            print(f"  🎥  Nouveau trailer trouvé : {new_trailer}")
        else:
            print("  ❌  Aucun trailer trouvé sur YouTube")

# === SAUVEGARDE ===
with open(SQL_OUTPUT_FILE, "w", encoding="utf-8") as f:
    f.write(updated_sql)

print(f"\n✅ Fichier mis à jour : {SQL_OUTPUT_FILE}")
