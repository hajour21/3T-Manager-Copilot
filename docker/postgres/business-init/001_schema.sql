CREATE TABLE agencies (id integer PRIMARY KEY, nom text NOT NULL, segment text NOT NULL, ville text NOT NULL);
CREATE TABLE clients (id integer PRIMARY KEY, type text NOT NULL, pays text NOT NULL);
CREATE TABLE fournisseurs (id integer PRIMARY KEY, nom text NOT NULL, type text NOT NULL, pays text NOT NULL);
CREATE TABLE hotels (id integer PRIMARY KEY, nom text NOT NULL, ville text NOT NULL, etoiles integer NOT NULL, fournisseur_id integer NOT NULL REFERENCES fournisseurs(id));
CREATE TABLE exchange_rates (date_taux date NOT NULL, devise varchar(3) NOT NULL, taux_tnd numeric(12,4) NOT NULL CHECK (taux_tnd > 0), PRIMARY KEY (date_taux, devise));
CREATE TABLE bookings (
    id integer PRIMARY KEY, date_creation date NOT NULL, date_service date NOT NULL,
    produit text NOT NULL, statut text NOT NULL, canal text NOT NULL,
    agence_id integer NOT NULL REFERENCES agencies(id), client_id integer NOT NULL REFERENCES clients(id),
    fournisseur_id integer NOT NULL REFERENCES fournisseurs(id), prix_net numeric(14,2) NOT NULL,
    prix_vente numeric(14,2) NOT NULL, devise varchar(3) NOT NULL, hotel_id integer REFERENCES hotels(id),
    CONSTRAINT bookings_dates_check CHECK (date_creation <= date_service),
    CONSTRAINT bookings_price_check CHECK (prix_net >= 0 AND prix_vente >= prix_net),
    CONSTRAINT bookings_product_check CHECK (produit IN ('hotel','vol','transfert')),
    CONSTRAINT bookings_channel_check CHECK (canal IN ('B2B','B2C')),
    CONSTRAINT bookings_currency_check CHECK (devise IN ('EUR','USD','TND'))
);
CREATE INDEX bookings_date_creation_idx ON bookings (date_creation);
CREATE INDEX bookings_date_service_idx ON bookings (date_service);
CREATE INDEX bookings_supplier_idx ON bookings (fournisseur_id);
CREATE INDEX bookings_hotel_idx ON bookings (hotel_id);
