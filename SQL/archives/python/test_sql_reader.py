import re
from pathlib import Path

sql = Path("bdItems.sql").read_text(encoding="utf-8")

print("=== FILMS TROUVÉS ===")
for match in re.finditer(r"INSERT INTO Film.*?\((.*?)\);", sql, re.DOTALL):
    print(match.group(1)[:300], "...\n")

print("\n=== LIVRES TROUVÉS ===")
for match in re.finditer(r"INSERT INTO Livre.*?\((.*?)\);", sql, re.DOTALL):
    print(match.group(1)[:300], "...\n")
