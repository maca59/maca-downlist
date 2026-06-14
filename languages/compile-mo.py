#!/usr/bin/env python3
"""Compile maca-downlist-*.po to .mo (requires polib: pip install polib)."""
import glob
import os
import sys

try:
    import polib
except ImportError:
    print('Install polib: pip install polib')
    sys.exit(1)

root = os.path.dirname(os.path.abspath(__file__))
for path in glob.glob(os.path.join(root, 'maca-downlist-*.po')):
    po = polib.pofile(path)
    mo_path = path[:-3] + '.mo'
    po.save_as_mofile(mo_path)
    print('Compiled:', os.path.basename(mo_path))

print('Done.')
