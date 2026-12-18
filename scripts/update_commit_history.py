from pathlib import Path
import subprocess

ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / 'docs' / 'COMMIT_HISTORY.md'
BASE = 'https://github.com/fyusuf85-source/kepegawaian/commit/'

def git(*args):
    return subprocess.check_output(['git', *args], cwd=ROOT, encoding='utf-8', errors='replace').strip()

lines = [
    '# Riwayat commit',
    '',
    'Daftar dihasilkan dari riwayat Git lokal. Tautan commit membuka perubahan lengkap di GitHub.',
    'Daftar mencatat berkas yang berubah, termasuk penambahan, perubahan, penghapusan, dan pemindahan.',
    '',
    'Perbarui dengan `python scripts/update_commit_history.py` setelah commit yang ingin dicatat tersedia.',
    'Commit yang memperbarui daftar ini sendiri akan muncul pada pembaruan berikutnya.',
    '',
]
commits = git('log', '--reverse', '--format=%H%x09%as%x09%s').splitlines()
for entry in commits:
    sha, date, subject = entry.split('\t', 2)
    paths = git('diff-tree', '--root', '--no-commit-id', '--name-status', '-r', '-M', sha).splitlines()
    lines.extend([f'## [{sha[:7]}]({BASE}{sha}) · {date}', '', subject, '', '<details>', f'<summary>{len(paths)} perubahan berkas</summary>', ''])
    for path in paths:
        status, *names = path.split('\t')
        label = {'A':'Tambah','M':'Ubah','D':'Hapus'}.get(status, 'Pindah' if status.startswith('R') else status)
        lines.append(f'- {label} · ' + ' → '.join(f'`{name}`' for name in names))
    lines.extend(['', '</details>', ''])
OUTPUT.write_text('\n'.join(lines), encoding='utf-8', newline='\n')
print(f'{len(commits)} commit dicatat di {OUTPUT}')
