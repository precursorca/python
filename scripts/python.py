#!/usr/local/munkireport/munkireport-python3
import plistlib
import subprocess
import os
import sys

sys.path.insert(0, '/usr/local/munkireport')

from munkilib import FoundationPlist

# Labels and paths
NAMES = [
    "Xcode_Python",
    "Homebrew_Python",
    "Munki_Python",
    "Munkireport_Python2",
    "Munkireport_Python3",
    "AutoPkgr_Python",
]

PATHS = [
    "/usr/bin/python3",
    "/opt/homebrew/bin/python3",
    "/usr/local/munki/Python.framework/Versions/Current/bin/python3",
    "/usr/local/munkireport/munkireport-python2",
    "/usr/local/munkireport/munkireport-python3",
    "/Library/AutoPkg/Python3/Python.framework/Versions/Current/bin/python3",
]


def developer_dir_has_clang():
    """True only if the selected developer dir already has clang.

    Do not call xcrun, xcodebuild, or /usr/bin/clang — those shims can show
    the Command Line Tools install popup. xcode-select -p does not.
    /usr/bin/python3 is also a shim; skip it unless this returns True.
    """
    try:
        proc = subprocess.run(
            ['/usr/bin/xcode-select', '-p'],
            capture_output=True, text=True, timeout=5
        )
    except (OSError, subprocess.TimeoutExpired):
        return False
    if proc.returncode != 0:
        return False
    dev = (proc.stdout or '').strip()
    if not dev or not os.path.isdir(dev):
        return False
    for clang in (
        os.path.join(dev, 'usr', 'bin', 'clang'),
        os.path.join(dev, 'Toolchains', 'XcodeDefault.xctoolchain', 'usr', 'bin', 'clang'),
    ):
        if os.path.isfile(clang) and os.access(clang, os.X_OK):
            return True
    return False


results = []

for name, path in zip(NAMES, PATHS):

    if not os.access(path, os.X_OK):
        continue  # skip non-existent or non-executable paths

    # /usr/bin/python3 is an Apple shim; running it without a real compiler
    # pops the "install command line developer tools" dialog.
    if path == "/usr/bin/python3" and not developer_dir_has_clang():
        continue

    entry = {
        "label": name,
        "path": path,
        "version": "",
        "notes": ""
    }

    try:
        proc = subprocess.run(
            [path, "--version"],
            capture_output=True,
            text=True
        )
        output = proc.stderr.strip() if proc.stderr else proc.stdout.strip()

        # Handle Xcode Python reporting Xcode message
        if name == "Xcode_Python" and "xcode" in output.lower():
            entry["notes"] = output
        else:
            parts = output.split()
            if len(parts) >= 2:
                entry["version"] = parts[1]

    except Exception as e:
        entry["notes"] = f"Error running python: {e}"

    # ❗ Skip Xcode stub python so no entry appears
    if name == "Xcode_Python" and entry["version"] == "" and "xcode" in entry["notes"].lower():
        continue

    # Only append entries that actually exist
    results.append(entry)


def main():
    cachedir = '%s/cache' % os.path.dirname(os.path.realpath(__file__))
    output_plist = os.path.join(cachedir, 'python.plist')

    # Write only the list or empty dict if nothing exists
    data = results if results else {}

    with open(output_plist, "wb") as fp:
        plistlib.dump(data, fp)


if __name__ == "__main__":
    main()
