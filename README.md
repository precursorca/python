# python module
A python module for munkireport

> v. 1.0.2 
> November 22, 2025 
> Alex Narvey / Precursor.ca
> 
<img width="1006" height="270" alt="python_widgets" src="https://github.com/user-attachments/assets/4f4cb536-c068-4c90-b6f3-6c92ae54eb0d" />

<img width="1157" height="280" alt="python_listing" src="https://github.com/user-attachments/assets/2817d082-af9d-4d63-a8ef-cb03a817f90e" />

Reports on various installations of python including:

* Xcode python
* homebrew python
* munki python
* munkireport python (versions 2 and 3)
* autopkgr python

Also shows the version of python and where it is located in the file system.

## Table Schema

* label - VARCHAR(255) - Python install label (e.g. Xcode, Homebrew, Munki, MunkiReport, AutoPkgr)
* path - VARCHAR(255) - Path to the Python binary
* version - VARCHAR(255) - Reported Python version
* notes - TEXT - Extra notes about the install

## Notes


## Updates

* November 22, 2025 Version 1.0.2, improved formatting of client tab.
* November 21, 2025 Version 1.0.1, correct script so it doesn't report munkipython as an Xcode python too.
* November 19, 2025 Version 1.0.0 

## Contributors
* Alex Narvey

—
Alex Narvey
precursor.ca
