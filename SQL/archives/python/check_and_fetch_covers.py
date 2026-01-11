import os
import re
import requests
from urllib.parse import quote

# === CONFIGURATION ===
TMDB_API_KEY = "9959df035067f07c6558ecb731465399"  # ta clé TMDb
SQL_FILE = "bdItems_Final"
MOVIE_DIR = "covers/movies"
BOOK_DIR = "covers/books"

os.makedirs(MOVIE_DIR, exist_ok=True)
os.makedirs(BOOK_DIR, exist_ok=True)

def safe_filename(name):
    return re.sub(r'[^a-zA-Z0-9_-]', '_', name)

# --- FILMS ---

def get_tmdb_poster_url(title, year):
    url = f"https://api.themoviedb.org/3/search/movie?api_key={TMDB_API_KEY}&query={quote(title)}&year={year}"
    r = requests.get(url).json()
    results = r.get("results", [])
    if results:
        path = results[0].get("poster_path")
        if path:
            return "https://image.tmdb.org/t/p/original" + path
    return None

def download_image(url, path):
    try:
        if not os.path.exists(path):
            img = requests.get(url, timeout=10)
            if img.status_code == 200:
                with open(path, "wb") as f:
                    f.write(img.content)
                return True
        return False
    except:
        return False

# --- LIVRES ---

def get_openlibrary_cover(title):
    url = f"https://openlibrary.org/search.json?title={quote(title)}&limit=1"
    r = requests.get(url).json()
    docs = r.get("docs", [])
    if docs and "cover_i" in docs[0]:
        cover_id = docs[0]["cover_i"]
        return f"https://covers.openlibrary.org/b/id/{cover_id}-L.jpg"
    return None

# === LECTURE DU SQL ===
with open(SQL_FILE, "r", encoding="utf-8") as f:
    sql = f.read()

# === EXTRACTION FILMS ===
films = re.findall(
    r"\((\d+),'([^']+)','','([^']*)',(\d+),", sql
)

print(f"\n🎬 === Vérification des films ===\n")
for film in films:
    _, titre, _, annee = film
    filename = safe_filename(titre) + ".jpg"
    path = os.path.join(MOVIE_DIR, filename)
    if os.path.exists(path):
        print(f"✅ {titre} — déjà présent")
    else:
        url = get_tmdb_poster_url(titre, annee)
        if url and download_image(url, path):
            print(f"🖼️ {titre} — téléchargé depuis TMDb")
        else:
            print(f"❌ {titre} — pas trouvé sur TMDb")

# === EXTRACTION LIVRES ===
livres = re.findall(
    r"\((\d+),'([^']+)'", sql
)

print(f"\n📚 === Vérification des livres ===\n")
for livre in livres:
    _, titre = livre
    filename = safe_filename(titre) + ".jpg"
    path = os.path.join(BOOK_DIR, filename)
    if os.path.exists(path):
        print(f"✅ {titre} — déjà présent")
    else:
        url = get_openlibrary_cover(titre)
        if url and download_image(url, path):
            print(f"📘 {titre} — téléchargé depuis OpenLibrary")
        else:
            print(f"❌ {titre} — pas trouvé sur OpenLibrary")

print("\n✅ Vérification terminée !")

