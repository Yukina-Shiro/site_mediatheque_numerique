import os
import re
import requests
from pathlib import Path

TMDB_API_KEY = "9959df035067f07c6558ecb731465399"

INPUT_SQL = "bdItems.sql"
OUTPUT_SQL = "bdItems_with_covers.sql"

BOOK_DIR = Path("covers/books")
MOVIE_DIR = Path("covers/movies")
BOOK_DIR.mkdir(parents=True, exist_ok=True)
MOVIE_DIR.mkdir(parents=True, exist_ok=True)

def download_image(url, path):
    try:
        r = requests.get(url, timeout=10)
        r.raise_for_status()
        with open(path, "wb") as f:
            f.write(r.content)
        print(f"✅ Téléchargé : {path}")
        return True
    except Exception as e:
        print(f"⚠️ Erreur téléchargement {url} : {e}")
        return False

def get_book_cover(title):
    try:
        r = requests.get("https://openlibrary.org/search.json", params={"title": title}, timeout=10)
        r.raise_for_status()
        data = r.json()
        if data["docs"]:
            doc = data["docs"][0]
            if "cover_i" in doc:
                return f"https://covers.openlibrary.org/b/id/{doc['cover_i']}-L.jpg"
    except Exception as e:
        print(f"⚠️ OpenLibrary ({title}) : {e}")
    return None

def get_movie_poster(title):
    try:
        r = requests.get("https://api.themoviedb.org/3/search/movie",
                         params={"api_key": TMDB_API_KEY, "query": title},
                         timeout=10)
        r.raise_for_status()
        data = r.json()
        if data["results"]:
            poster = data["results"][0].get("poster_path")
            if poster:
                return f"https://image.tmdb.org/t/p/w500{poster}"
    except Exception as e:
        print(f"⚠️ TMDb ({title}) : {e}")
    return None

def process_sql(sql, type_obj):
    new_sql = sql
    table = "Livre" if type_obj == "book" else "Film"
    pattern = rf"INSERT INTO {table}.*?VALUES\s*(.*?);"
    matches = re.findall(pattern, sql, flags=re.DOTALL)

    for values_block in matches:
        tuples = re.findall(r"\((.*?)\)", values_block, flags=re.DOTALL)
        for tup in tuples:
            parts = [p.strip() for p in tup.split(",")]
            if len(parts) < 3:
                continue
            titre_match = re.search(r"'([^']+)'", tup)
            url_match = re.search(r"'(https://img\.example[^']*)'", tup)
            if not titre_match:
                continue
            titre = titre_match.group(1)
            if not url_match:
                continue
            current_url = url_match.group(1)
            if "img.example" not in current_url:
                continue

            print(f"{'📚' if type_obj=='book' else '🎬'} {titre}")
            if type_obj == "book":
                img_url = get_book_cover(titre)
                folder = BOOK_DIR
            else:
                img_url = get_movie_poster(titre)
                folder = MOVIE_DIR

            if img_url:
                filename = re.sub(r'[^a-zA-Z0-9_-]', "_", titre) + ".jpg"
                local_path = folder / filename
                if download_image(img_url, local_path):
                    new_sql = new_sql.replace(current_url, local_path.as_posix())

    return new_sql

def main():
    print("🔍 Lecture du fichier SQL...")
    sql = Path(INPUT_SQL).read_text(encoding="utf-8")

    print("📚 Traitement des livres...")
    sql = process_sql(sql, "book")

    print("🎬 Traitement des films...")
    sql = process_sql(sql, "movie")

    Path(OUTPUT_SQL).write_text(sql, encoding="utf-8")
    print(f"✅ Terminé ! Nouveau fichier : {OUTPUT_SQL}")

if __name__ == "__main__":
    main()
