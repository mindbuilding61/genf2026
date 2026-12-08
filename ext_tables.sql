#
# Add SQL definition of database tables
#
CREATE TABLE tt_content (
    tx_genf_buttons int unsigned DEFAULT 0 NOT NULL,
    tx_genf_button_alignment varchar(10) DEFAULT 'start' NOT NULL,
    tx_genf_button_gap int DEFAULT 12 NOT NULL
);
CREATE TABLE tx_genf_button (
    parentid int unsigned DEFAULT 0 NOT NULL,
    sorting int unsigned DEFAULT 0 NOT NULL,
    label varchar(255) DEFAULT '' NOT NULL,
    link varchar(2048) DEFAULT '' NOT NULL,
    icon varchar(16) DEFAULT 'none' NOT NULL,
    background varchar(7) DEFAULT '#164e83' NOT NULL,
    foreground varchar(7) DEFAULT '#ffffff' NOT NULL,
    hover_background varchar(7) DEFAULT '#10395f' NOT NULL,
    hover_foreground varchar(7) DEFAULT '#ffffff' NOT NULL,
    border_color varchar(7) DEFAULT '#164e83' NOT NULL,
    border_width int DEFAULT 0 NOT NULL,
    padding_x int DEFAULT 24 NOT NULL,
    padding_y int DEFAULT 12 NOT NULL,
    radius int DEFAULT 6 NOT NULL,
    font_size int DEFAULT 16 NOT NULL,
    font_weight varchar(3) DEFAULT '600' NOT NULL,
    KEY parent_sorting (parentid,sorting)
);
