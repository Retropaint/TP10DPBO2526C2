# Shelter Manager CMS

## Usage

1. Import `database.sql`, which will create everything (including database and samplesli
2. Run this using a PHP stack like XAMPP

## Architecture

This CMS uses MVVM (Model-View-ViewModel):

## Model

BaseModel.php provides all the necessary CRUD operations and other helpers, to be inherited into other models for each database entry:

- AdopterModel
- AdoptionModel
- AnimalModel
- BaseModel
- SpeciesModel

## ViewModel

ViewModels take data from the Models and process them to be usable by the Views.

BaseViewModel provides some basic helpers for CrudViewModel. Keeping them separate will make it easier to create new ViewModels later.

CrudViewModel exposes only 1 function, `handle()` which takes an arbitrary `$action` parameter (decided from URL parameters) and returns the appropriate data.

## Views

The User interface, basically.

This has zero functionality aside from link references via `<a href='some_link'>`.
