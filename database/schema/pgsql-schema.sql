--
-- PostgreSQL database dump
--

\restrict eM44lUixLoOlapY3Ln0Ch9NLuFp5HTNfPqPzRPKsQIOqcRhBn2bMG22vYkDO7E7

-- Dumped from database version 16.13 (Ubuntu 16.13-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.13 (Ubuntu 16.13-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: activity_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.activity_logs (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    action character varying(255) NOT NULL,
    model_type character varying(255),
    model_id bigint,
    description character varying(255) NOT NULL,
    old_values json,
    new_values json,
    ip_address character varying(45),
    user_agent character varying(255),
    created_at timestamp(0) without time zone NOT NULL,
    CONSTRAINT activity_logs_action_check CHECK (((action)::text = ANY ((ARRAY['create'::character varying, 'update'::character varying, 'delete'::character varying, 'restore'::character varying, 'login'::character varying, 'logout'::character varying, 'export'::character varying])::text[])))
);


--
-- Name: COLUMN activity_logs.model_type; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.activity_logs.model_type IS 'Ex: App\Models\Sale, App\Models\Product';


--
-- Name: COLUMN activity_logs.model_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.activity_logs.model_id IS 'ID de l''enregistrement concerné';


--
-- Name: COLUMN activity_logs.description; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.activity_logs.description IS 'Ex: Vente VTE-2024-00001 créée';


--
-- Name: COLUMN activity_logs.old_values; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.activity_logs.old_values IS 'Valeurs avant modification';


--
-- Name: COLUMN activity_logs.new_values; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.activity_logs.new_values IS 'Valeurs après modification';


--
-- Name: activity_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.activity_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: activity_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.activity_logs_id_seq OWNED BY public.activity_logs.id;


--
-- Name: brands; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.brands (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    logo_path character varying(255),
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: brands_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.brands_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: brands_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.brands_id_seq OWNED BY public.brands.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notifications (
    id uuid NOT NULL,
    type character varying(255) NOT NULL,
    notifiable_type character varying(255) NOT NULL,
    notifiable_id bigint NOT NULL,
    data text NOT NULL,
    read_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payments (
    id bigint NOT NULL,
    sale_id bigint NOT NULL,
    amount bigint NOT NULL,
    payment_method character varying(255) NOT NULL,
    transaction_reference character varying(255),
    mobile_number character varying(255),
    bank_name character varying(255),
    payment_date date NOT NULL,
    notes text,
    created_by bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT payments_amount_check CHECK ((amount > 0)),
    CONSTRAINT payments_payment_method_check CHECK (((payment_method)::text = ANY ((ARRAY['cash'::character varying, 'mobile_money'::character varying, 'bank_transfer'::character varying, 'cheque'::character varying, 'card'::character varying, 'trade_in'::character varying])::text[])))
);


--
-- Name: COLUMN payments.amount; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.payments.amount IS 'Montant de ce paiement';


--
-- Name: COLUMN payments.transaction_reference; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.payments.transaction_reference IS 'Référence de la transaction mobile money ou virement';


--
-- Name: COLUMN payments.mobile_number; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.payments.mobile_number IS 'Numéro mobile money';


--
-- Name: COLUMN payments.bank_name; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.payments.bank_name IS 'Nom de la banque si virement ou chèque';


--
-- Name: COLUMN payments.payment_date; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.payments.payment_date IS 'Date du paiement';


--
-- Name: payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: payments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.payments_id_seq OWNED BY public.payments.id;


--
-- Name: price_histories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.price_histories (
    id bigint NOT NULL,
    product_model_id bigint,
    product_id bigint,
    old_purchase_price bigint,
    old_client_price bigint,
    old_reseller_price bigint,
    new_purchase_price bigint,
    new_client_price bigint,
    new_reseller_price bigint,
    reason character varying(255),
    created_by bigint NOT NULL,
    created_at timestamp(0) without time zone NOT NULL
);


--
-- Name: COLUMN price_histories.old_purchase_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.old_purchase_price IS 'Ancien prix d''achat';


--
-- Name: COLUMN price_histories.old_client_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.old_client_price IS 'Ancien prix de vente client';


--
-- Name: COLUMN price_histories.old_reseller_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.old_reseller_price IS 'Ancien prix de vente revendeur';


--
-- Name: COLUMN price_histories.new_purchase_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.new_purchase_price IS 'Nouveau prix d''achat';


--
-- Name: COLUMN price_histories.new_client_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.new_client_price IS 'Nouveau prix de vente client';


--
-- Name: COLUMN price_histories.new_reseller_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.new_reseller_price IS 'Nouveau prix de vente revendeur';


--
-- Name: COLUMN price_histories.reason; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.price_histories.reason IS 'Ex: Réajustement marché, Promotion, Erreur corrigée';


--
-- Name: price_histories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.price_histories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: price_histories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.price_histories_id_seq OWNED BY public.price_histories.id;


--
-- Name: product_models; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.product_models (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    brand_id bigint NOT NULL,
    model_number character varying(255),
    category character varying(255) NOT NULL,
    condition character varying(255) DEFAULT 'sealed'::character varying NOT NULL,
    description text,
    image_path character varying(255),
    is_serialized boolean DEFAULT true NOT NULL,
    color character varying(255),
    ram_gb smallint,
    storage_gb smallint,
    storage_type character varying(255),
    network character varying(255),
    sim_type character varying(255),
    screen_size character varying(255),
    cpu character varying(255),
    cpu_generation character varying(255),
    gpu character varying(255),
    screen_size_pc character varying(255),
    screen_resolution character varying(255),
    os character varying(255),
    battery character varying(255),
    pc_type character varying(255),
    connectivity character varying(255),
    stylus_support character varying(255),
    accessory_type character varying(255),
    compatibility character varying(255),
    connector_type character varying(255),
    quantity_stock integer DEFAULT 0 NOT NULL,
    quantity_sold integer DEFAULT 0 NOT NULL,
    stock_minimum integer DEFAULT 0 NOT NULL,
    default_purchase_price bigint,
    default_client_price bigint,
    default_reseller_price bigint,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT product_models_category_check CHECK (((category)::text = ANY ((ARRAY['telephone'::character varying, 'pc'::character varying, 'tablet'::character varying, 'accessory'::character varying, 'sextoys'::character varying])::text[]))),
    CONSTRAINT product_models_condition_check CHECK (((condition)::text = ANY ((ARRAY['sealed'::character varying, 'refurbished'::character varying, 'used'::character varying, 'defective'::character varying])::text[]))),
    CONSTRAINT product_models_pc_type_check CHECK (((pc_type)::text = ANY ((ARRAY['laptop'::character varying, 'desktop'::character varying, 'all_in_one'::character varying, 'mini_pc'::character varying])::text[])))
);


--
-- Name: COLUMN product_models.is_serialized; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.product_models.is_serialized IS 'true = IMEI/serial | false = quantity (accessories)';


--
-- Name: product_models_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.product_models_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: product_models_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.product_models_id_seq OWNED BY public.product_models.id;


--
-- Name: product_returns; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.product_returns (
    id bigint NOT NULL,
    product_id bigint NOT NULL,
    sale_id bigint NOT NULL,
    replacement_product_id bigint,
    reason text NOT NULL,
    notes text,
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    declared_by bigint NOT NULL,
    replaced_by bigint,
    sent_at timestamp(0) without time zone,
    replaced_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT product_returns_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'sent_to_supplier'::character varying, 'replacement_received'::character varying])::text[])))
);


--
-- Name: product_returns_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.product_returns_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: product_returns_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.product_returns_id_seq OWNED BY public.product_returns.id;


--
-- Name: products; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.products (
    id bigint NOT NULL,
    product_model_id bigint NOT NULL,
    imei character varying(255),
    serial_number character varying(255),
    state character varying(255) DEFAULT 'available'::character varying NOT NULL,
    location character varying(255) DEFAULT 'store'::character varying NOT NULL,
    defects text,
    notes text,
    purchase_price bigint NOT NULL,
    client_price bigint NOT NULL,
    reseller_price bigint NOT NULL,
    purchase_date date,
    supplier_id bigint,
    created_by bigint,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT products_location_check CHECK (((location)::text = ANY (ARRAY['store'::text, 'transit'::text, 'client'::text, 'reseller'::text, 'repair_shop'::text, 'reprise'::text, 'supplier_return'::text]))),
    CONSTRAINT products_prices_check CHECK (((purchase_price >= 0) AND (client_price >= 0) AND (reseller_price >= 0))),
    CONSTRAINT products_retail_gte_purchase CHECK ((client_price >= purchase_price)),
    CONSTRAINT products_state_check CHECK (((state)::text = ANY (ARRAY['available'::text, 'sold'::text, 'reserved'::text, 'returned'::text, 'defective'::text, 'in_repair'::text, 'returned_to_supplier'::text, 'trade_in'::text]))),
    CONSTRAINT products_valid_state CHECK (((state)::text = ANY ((ARRAY['available'::character varying, 'sold'::character varying, 'reserved'::character varying, 'returned'::character varying, 'returned_to_supplier'::character varying, 'defective'::character varying, 'in_repair'::character varying, 'trade_in'::character varying, 'lost'::character varying])::text[])))
);


--
-- Name: COLUMN products.imei; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.imei IS 'IMEI pour les téléphones';


--
-- Name: COLUMN products.serial_number; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.serial_number IS 'Numéro de série pour PC/tablettes';


--
-- Name: COLUMN products.defects; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.defects IS 'Défauts constatés sur cette unité spécifique';


--
-- Name: COLUMN products.purchase_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.purchase_price IS 'Prix d''achat réel de cette unité';


--
-- Name: COLUMN products.client_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.client_price IS 'Prix de vente pour les clients';


--
-- Name: COLUMN products.reseller_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.reseller_price IS 'Prix de vente pour les revendeurs';


--
-- Name: products_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.products_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: products_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.products_id_seq OWNED BY public.products.id;


--
-- Name: purchase_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchase_items (
    id bigint NOT NULL,
    purchase_id bigint NOT NULL,
    product_model_id bigint NOT NULL,
    product_id bigint,
    quantity integer DEFAULT 1 NOT NULL,
    unit_purchase_price bigint NOT NULL,
    unit_client_price bigint NOT NULL,
    unit_reseller_price bigint NOT NULL,
    line_total bigint NOT NULL,
    condition character varying(255) DEFAULT 'sealed'::character varying NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT purchase_items_condition_check CHECK (((condition)::text = ANY ((ARRAY['sealed'::character varying, 'refurbished'::character varying, 'used'::character varying, 'defective'::character varying])::text[]))),
    CONSTRAINT purchase_items_quantity_check CHECK (((quantity > 0) AND (unit_purchase_price > 0)))
);


--
-- Name: COLUMN purchase_items.unit_purchase_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchase_items.unit_purchase_price IS 'Prix d''achat unitaire';


--
-- Name: COLUMN purchase_items.unit_client_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchase_items.unit_client_price IS 'Prix de vente client fixé à l''achat';


--
-- Name: COLUMN purchase_items.unit_reseller_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchase_items.unit_reseller_price IS 'Prix de vente revendeur fixé à l''achat';


--
-- Name: COLUMN purchase_items.line_total; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchase_items.line_total IS 'unit_purchase_price * quantity';


--
-- Name: purchase_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.purchase_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: purchase_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.purchase_items_id_seq OWNED BY public.purchase_items.id;


--
-- Name: purchases; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchases (
    id bigint NOT NULL,
    reference character varying(255) NOT NULL,
    supplier_id bigint NOT NULL,
    total_amount bigint DEFAULT '0'::bigint NOT NULL,
    paid_amount bigint DEFAULT '0'::bigint NOT NULL,
    payment_status character varying(255) DEFAULT 'unpaid'::character varying NOT NULL,
    status character varying(255) DEFAULT 'received'::character varying NOT NULL,
    payment_method character varying(255),
    transaction_reference character varying(255),
    purchase_date date NOT NULL,
    due_date date,
    notes text,
    created_by bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT purchases_amounts_check CHECK (((total_amount > 0) AND (paid_amount >= 0) AND (paid_amount <= total_amount))),
    CONSTRAINT purchases_payment_method_check CHECK (((payment_method)::text = ANY ((ARRAY['cash'::character varying, 'mobile_money'::character varying, 'bank_transfer'::character varying, 'cheque'::character varying])::text[]))),
    CONSTRAINT purchases_payment_status_check CHECK (((payment_status)::text = ANY ((ARRAY['paid'::character varying, 'partial'::character varying, 'unpaid'::character varying])::text[]))),
    CONSTRAINT purchases_status_check CHECK (((status)::text = ANY ((ARRAY['received'::character varying, 'pending'::character varying, 'cancelled'::character varying])::text[]))),
    CONSTRAINT purchases_valid_status CHECK (((payment_status)::text = ANY ((ARRAY['paid'::character varying, 'partial'::character varying, 'unpaid'::character varying])::text[])))
);


--
-- Name: COLUMN purchases.reference; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchases.reference IS 'Ex: ACH-2024-00001';


--
-- Name: COLUMN purchases.total_amount; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchases.total_amount IS 'Montant total de la commande';


--
-- Name: COLUMN purchases.paid_amount; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchases.paid_amount IS 'Montant déjà payé au fournisseur';


--
-- Name: COLUMN purchases.transaction_reference; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchases.transaction_reference IS 'Référence paiement fournisseur';


--
-- Name: COLUMN purchases.purchase_date; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchases.purchase_date IS 'Date d''achat/réception';


--
-- Name: COLUMN purchases.due_date; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.purchases.due_date IS 'Date limite paiement fournisseur';


--
-- Name: purchases_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.purchases_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: purchases_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.purchases_id_seq OWNED BY public.purchases.id;


--
-- Name: resellers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.resellers (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    phone character varying(255) NOT NULL,
    phone_secondary character varying(255),
    email character varying(255),
    address text,
    solde_du bigint DEFAULT '0'::bigint NOT NULL,
    notes text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: COLUMN resellers.solde_du; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.resellers.solde_du IS 'Montant total dû par ce revendeur';


--
-- Name: resellers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.resellers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: resellers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.resellers_id_seq OWNED BY public.resellers.id;


--
-- Name: sale_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sale_items (
    id bigint NOT NULL,
    sale_id bigint NOT NULL,
    product_model_id bigint NOT NULL,
    product_id bigint,
    quantity integer DEFAULT 1 NOT NULL,
    unit_price bigint NOT NULL,
    purchase_price_snapshot bigint NOT NULL,
    discount bigint DEFAULT '0'::bigint NOT NULL,
    line_total bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT sale_items_price_check CHECK ((unit_price > 0)),
    CONSTRAINT sale_items_quantity_check CHECK ((quantity > 0))
);


--
-- Name: COLUMN sale_items.unit_price; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sale_items.unit_price IS 'Prix unitaire au moment de la vente';


--
-- Name: COLUMN sale_items.purchase_price_snapshot; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sale_items.purchase_price_snapshot IS 'Prix d''achat au moment de la vente (pour calcul marge)';


--
-- Name: COLUMN sale_items.discount; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sale_items.discount IS 'Remise accordée sur cette ligne';


--
-- Name: COLUMN sale_items.line_total; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sale_items.line_total IS '(unit_price - discount) * quantity';


--
-- Name: sale_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.sale_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: sale_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.sale_items_id_seq OWNED BY public.sale_items.id;


--
-- Name: sales; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sales (
    id bigint NOT NULL,
    reference character varying(255) NOT NULL,
    customer_type character varying(255) NOT NULL,
    reseller_id bigint,
    customer_name character varying(255),
    customer_phone character varying(255),
    total_amount bigint DEFAULT '0'::bigint NOT NULL,
    paid_amount bigint DEFAULT '0'::bigint NOT NULL,
    payment_status character varying(255) DEFAULT 'unpaid'::character varying NOT NULL,
    sale_status character varying(255) DEFAULT 'completed'::character varying NOT NULL,
    is_trade_in boolean DEFAULT false NOT NULL,
    trade_in_product_id bigint,
    trade_in_value bigint,
    trade_in_notes text,
    due_date date,
    notes text,
    created_by bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT sales_amounts_check CHECK (((total_amount > 0) AND (paid_amount >= 0) AND (paid_amount <= total_amount))),
    CONSTRAINT sales_customer_type_check CHECK (((customer_type)::text = ANY ((ARRAY['client'::character varying, 'reseller'::character varying])::text[]))),
    CONSTRAINT sales_payment_status_check CHECK (((payment_status)::text = ANY ((ARRAY['paid'::character varying, 'partial'::character varying, 'unpaid'::character varying])::text[]))),
    CONSTRAINT sales_sale_status_check CHECK (((sale_status)::text = ANY ((ARRAY['completed'::character varying, 'cancelled'::character varying, 'partial_return'::character varying, 'full_return'::character varying])::text[]))),
    CONSTRAINT sales_valid_status CHECK (((payment_status)::text = ANY ((ARRAY['paid'::character varying, 'partial'::character varying, 'unpaid'::character varying])::text[])))
);


--
-- Name: COLUMN sales.reference; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.reference IS 'Ex: VTE-2024-00001';


--
-- Name: COLUMN sales.total_amount; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.total_amount IS 'Montant total de la vente';


--
-- Name: COLUMN sales.paid_amount; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.paid_amount IS 'Montant déjà payé';


--
-- Name: COLUMN sales.is_trade_in; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.is_trade_in IS 'Vente avec échange de produit';


--
-- Name: COLUMN sales.trade_in_value; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.trade_in_value IS 'Valeur estimée du produit échangé';


--
-- Name: COLUMN sales.trade_in_notes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.trade_in_notes IS 'État et notes sur le produit échangé';


--
-- Name: COLUMN sales.due_date; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.sales.due_date IS 'Date limite de paiement du reliquat';


--
-- Name: sales_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.sales_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: sales_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.sales_id_seq OWNED BY public.sales.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: settings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.settings (
    id bigint NOT NULL,
    key character varying(255) NOT NULL,
    value text,
    type character varying(255) DEFAULT 'string'::character varying NOT NULL,
    "group" character varying(255) DEFAULT 'general'::character varying NOT NULL,
    label character varying(255) NOT NULL,
    description text,
    is_public boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: COLUMN settings.key; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings.key IS 'Ex: boutique.nom, theme.primary';


--
-- Name: COLUMN settings.value; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings.value IS 'Valeur du paramètre';


--
-- Name: COLUMN settings.type; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings.type IS 'string, boolean, integer, color, image';


--
-- Name: COLUMN settings."group"; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings."group" IS 'general, theme, vente, notifications';


--
-- Name: COLUMN settings.label; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings.label IS 'Libellé affiché dans les paramètres';


--
-- Name: COLUMN settings.description; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings.description IS 'Explication du paramètre';


--
-- Name: COLUMN settings.is_public; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.settings.is_public IS 'Visible par les vendeurs ou admin uniquement';


--
-- Name: settings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.settings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: settings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.settings_id_seq OWNED BY public.settings.id;


--
-- Name: stock_movements; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_movements (
    id bigint NOT NULL,
    product_model_id bigint NOT NULL,
    product_id bigint,
    type character varying(255) NOT NULL,
    quantity integer DEFAULT 1 NOT NULL,
    quantity_before integer NOT NULL,
    quantity_after integer NOT NULL,
    location_from character varying(255),
    location_to character varying(255),
    moveable_type character varying(255),
    moveable_id bigint,
    notes text,
    created_by bigint NOT NULL,
    created_at timestamp(0) without time zone NOT NULL,
    CONSTRAINT stock_movements_type_check CHECK (((type)::text = ANY (ARRAY['stock_in'::text, 'sale_out'::text, 'client_return'::text, 'supplier_return'::text, 'transfer'::text, 'adjustment'::text, 'loss'::text, 'trade_in'::text])))
);


--
-- Name: COLUMN stock_movements.quantity_before; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.stock_movements.quantity_before IS 'Stock avant mouvement';


--
-- Name: COLUMN stock_movements.quantity_after; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.stock_movements.quantity_after IS 'Stock après mouvement';


--
-- Name: stock_movements_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_movements_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_movements_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_movements_id_seq OWNED BY public.stock_movements.id;


--
-- Name: suppliers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.suppliers (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    phone character varying(255) NOT NULL,
    phone_secondary character varying(255),
    email character varying(255),
    address text,
    country character varying(255),
    notes text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: COLUMN suppliers.country; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.suppliers.country IS 'Pays du fournisseur — utile si import';


--
-- Name: suppliers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.suppliers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: suppliers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.suppliers_id_seq OWNED BY public.suppliers.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role character varying(255) DEFAULT 'vendeur'::character varying NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY ((ARRAY['admin'::character varying, 'vendeur'::character varying])::text[])))
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: activity_logs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs ALTER COLUMN id SET DEFAULT nextval('public.activity_logs_id_seq'::regclass);


--
-- Name: brands id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands ALTER COLUMN id SET DEFAULT nextval('public.brands_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: payments id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments ALTER COLUMN id SET DEFAULT nextval('public.payments_id_seq'::regclass);


--
-- Name: price_histories id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.price_histories ALTER COLUMN id SET DEFAULT nextval('public.price_histories_id_seq'::regclass);


--
-- Name: product_models id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_models ALTER COLUMN id SET DEFAULT nextval('public.product_models_id_seq'::regclass);


--
-- Name: product_returns id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns ALTER COLUMN id SET DEFAULT nextval('public.product_returns_id_seq'::regclass);


--
-- Name: products id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products ALTER COLUMN id SET DEFAULT nextval('public.products_id_seq'::regclass);


--
-- Name: purchase_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchase_items ALTER COLUMN id SET DEFAULT nextval('public.purchase_items_id_seq'::regclass);


--
-- Name: purchases id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases ALTER COLUMN id SET DEFAULT nextval('public.purchases_id_seq'::regclass);


--
-- Name: resellers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.resellers ALTER COLUMN id SET DEFAULT nextval('public.resellers_id_seq'::regclass);


--
-- Name: sale_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sale_items ALTER COLUMN id SET DEFAULT nextval('public.sale_items_id_seq'::regclass);


--
-- Name: sales id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sales ALTER COLUMN id SET DEFAULT nextval('public.sales_id_seq'::regclass);


--
-- Name: settings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.settings ALTER COLUMN id SET DEFAULT nextval('public.settings_id_seq'::regclass);


--
-- Name: stock_movements id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements ALTER COLUMN id SET DEFAULT nextval('public.stock_movements_id_seq'::regclass);


--
-- Name: suppliers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers ALTER COLUMN id SET DEFAULT nextval('public.suppliers_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: activity_logs activity_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_pkey PRIMARY KEY (id);


--
-- Name: brands brands_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands
    ADD CONSTRAINT brands_name_unique UNIQUE (name);


--
-- Name: brands brands_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands
    ADD CONSTRAINT brands_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notifications notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: payments payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_pkey PRIMARY KEY (id);


--
-- Name: price_histories price_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.price_histories
    ADD CONSTRAINT price_histories_pkey PRIMARY KEY (id);


--
-- Name: product_models product_models_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_models
    ADD CONSTRAINT product_models_pkey PRIMARY KEY (id);


--
-- Name: product_returns product_returns_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns
    ADD CONSTRAINT product_returns_pkey PRIMARY KEY (id);


--
-- Name: products products_imei_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_imei_unique UNIQUE (imei);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (id);


--
-- Name: products products_serial_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_serial_number_unique UNIQUE (serial_number);


--
-- Name: purchase_items purchase_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchase_items
    ADD CONSTRAINT purchase_items_pkey PRIMARY KEY (id);


--
-- Name: purchases purchases_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT purchases_pkey PRIMARY KEY (id);


--
-- Name: purchases purchases_reference_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT purchases_reference_unique UNIQUE (reference);


--
-- Name: resellers resellers_phone_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.resellers
    ADD CONSTRAINT resellers_phone_unique UNIQUE (phone);


--
-- Name: resellers resellers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.resellers
    ADD CONSTRAINT resellers_pkey PRIMARY KEY (id);


--
-- Name: sale_items sale_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sale_items
    ADD CONSTRAINT sale_items_pkey PRIMARY KEY (id);


--
-- Name: sales sales_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sales
    ADD CONSTRAINT sales_pkey PRIMARY KEY (id);


--
-- Name: sales sales_reference_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sales
    ADD CONSTRAINT sales_reference_unique UNIQUE (reference);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: settings settings_key_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.settings
    ADD CONSTRAINT settings_key_unique UNIQUE (key);


--
-- Name: settings settings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.settings
    ADD CONSTRAINT settings_pkey PRIMARY KEY (id);


--
-- Name: stock_movements stock_movements_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT stock_movements_pkey PRIMARY KEY (id);


--
-- Name: suppliers suppliers_phone_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers
    ADD CONSTRAINT suppliers_phone_unique UNIQUE (phone);


--
-- Name: suppliers suppliers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers
    ADD CONSTRAINT suppliers_pkey PRIMARY KEY (id);


--
-- Name: product_models unique_model_condition; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_models
    ADD CONSTRAINT unique_model_condition UNIQUE (brand_id, name, storage_gb, ram_gb, condition);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: activity_logs_action_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_action_index ON public.activity_logs USING btree (action);


--
-- Name: activity_logs_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_created_at_index ON public.activity_logs USING btree (created_at);


--
-- Name: activity_logs_model_type_model_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_model_type_model_id_index ON public.activity_logs USING btree (model_type, model_id);


--
-- Name: activity_logs_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_user_id_index ON public.activity_logs USING btree (user_id);


--
-- Name: brands_is_active_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX brands_is_active_index ON public.brands USING btree (is_active);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: jobs_queue_reserved_at_available_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_reserved_at_available_at_index ON public.jobs USING btree (queue, reserved_at, available_at);


--
-- Name: notifications_notifiable_type_notifiable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX notifications_notifiable_type_notifiable_id_index ON public.notifications USING btree (notifiable_type, notifiable_id);


--
-- Name: payments_payment_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_payment_date_index ON public.payments USING btree (payment_date);


--
-- Name: payments_payment_method_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_payment_method_index ON public.payments USING btree (payment_method);


--
-- Name: payments_sale_id_payment_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_sale_id_payment_date_index ON public.payments USING btree (sale_id, payment_date);


--
-- Name: price_histories_product_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX price_histories_product_id_created_at_index ON public.price_histories USING btree (product_id, created_at);


--
-- Name: price_histories_product_model_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX price_histories_product_model_id_created_at_index ON public.price_histories USING btree (product_model_id, created_at);


--
-- Name: product_models_brand_id_category_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX product_models_brand_id_category_index ON public.product_models USING btree (brand_id, category);


--
-- Name: product_models_category_is_active_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX product_models_category_is_active_index ON public.product_models USING btree (category, is_active);


--
-- Name: product_models_is_serialized_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX product_models_is_serialized_index ON public.product_models USING btree (is_serialized);


--
-- Name: products_imei_deleted_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_imei_deleted_at_index ON public.products USING btree (imei, deleted_at);


--
-- Name: products_location_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_location_index ON public.products USING btree (location);


--
-- Name: products_product_model_id_state_location_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_product_model_id_state_location_index ON public.products USING btree (product_model_id, state, location);


--
-- Name: products_purchase_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_purchase_date_index ON public.products USING btree (purchase_date);


--
-- Name: products_state_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_state_index ON public.products USING btree (state);


--
-- Name: purchase_items_product_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchase_items_product_id_index ON public.purchase_items USING btree (product_id);


--
-- Name: purchase_items_product_model_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchase_items_product_model_id_index ON public.purchase_items USING btree (product_model_id);


--
-- Name: purchase_items_purchase_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchase_items_purchase_id_index ON public.purchase_items USING btree (purchase_id);


--
-- Name: purchases_payment_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchases_payment_status_index ON public.purchases USING btree (payment_status);


--
-- Name: purchases_purchase_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchases_purchase_date_index ON public.purchases USING btree (purchase_date);


--
-- Name: purchases_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchases_status_index ON public.purchases USING btree (status);


--
-- Name: purchases_supplier_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX purchases_supplier_id_index ON public.purchases USING btree (supplier_id);


--
-- Name: resellers_is_active_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX resellers_is_active_index ON public.resellers USING btree (is_active);


--
-- Name: sale_items_product_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sale_items_product_id_index ON public.sale_items USING btree (product_id);


--
-- Name: sale_items_product_model_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sale_items_product_model_id_index ON public.sale_items USING btree (product_model_id);


--
-- Name: sale_items_sale_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sale_items_sale_id_index ON public.sale_items USING btree (sale_id);


--
-- Name: sales_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sales_created_at_index ON public.sales USING btree (created_at);


--
-- Name: sales_customer_type_payment_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sales_customer_type_payment_status_index ON public.sales USING btree (customer_type, payment_status);


--
-- Name: sales_due_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sales_due_date_index ON public.sales USING btree (due_date);


--
-- Name: sales_reseller_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sales_reseller_id_index ON public.sales USING btree (reseller_id);


--
-- Name: sales_sale_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sales_sale_status_index ON public.sales USING btree (sale_status);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: settings_group_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX settings_group_index ON public.settings USING btree ("group");


--
-- Name: settings_is_public_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX settings_is_public_index ON public.settings USING btree (is_public);


--
-- Name: stock_movements_moveable_type_moveable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_movements_moveable_type_moveable_id_index ON public.stock_movements USING btree (moveable_type, moveable_id);


--
-- Name: stock_movements_product_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_movements_product_id_created_at_index ON public.stock_movements USING btree (product_id, created_at);


--
-- Name: stock_movements_product_model_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_movements_product_model_id_created_at_index ON public.stock_movements USING btree (product_model_id, created_at);


--
-- Name: stock_movements_type_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_movements_type_index ON public.stock_movements USING btree (type);


--
-- Name: suppliers_is_active_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX suppliers_is_active_index ON public.suppliers USING btree (is_active);


--
-- Name: activity_logs activity_logs_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: payments payments_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: payments payments_sale_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_sale_id_foreign FOREIGN KEY (sale_id) REFERENCES public.sales(id) ON DELETE CASCADE;


--
-- Name: price_histories price_histories_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.price_histories
    ADD CONSTRAINT price_histories_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: price_histories price_histories_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.price_histories
    ADD CONSTRAINT price_histories_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: price_histories price_histories_product_model_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.price_histories
    ADD CONSTRAINT price_histories_product_model_id_foreign FOREIGN KEY (product_model_id) REFERENCES public.product_models(id) ON DELETE CASCADE;


--
-- Name: product_models product_models_brand_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_models
    ADD CONSTRAINT product_models_brand_id_foreign FOREIGN KEY (brand_id) REFERENCES public.brands(id) ON DELETE RESTRICT;


--
-- Name: product_returns product_returns_declared_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns
    ADD CONSTRAINT product_returns_declared_by_foreign FOREIGN KEY (declared_by) REFERENCES public.users(id);


--
-- Name: product_returns product_returns_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns
    ADD CONSTRAINT product_returns_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: product_returns product_returns_replaced_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns
    ADD CONSTRAINT product_returns_replaced_by_foreign FOREIGN KEY (replaced_by) REFERENCES public.users(id);


--
-- Name: product_returns product_returns_replacement_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns
    ADD CONSTRAINT product_returns_replacement_product_id_foreign FOREIGN KEY (replacement_product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: product_returns product_returns_sale_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.product_returns
    ADD CONSTRAINT product_returns_sale_id_foreign FOREIGN KEY (sale_id) REFERENCES public.sales(id) ON DELETE CASCADE;


--
-- Name: products products_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: products products_product_model_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_product_model_id_foreign FOREIGN KEY (product_model_id) REFERENCES public.product_models(id) ON DELETE RESTRICT;


--
-- Name: products products_supplier_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_supplier_id_foreign FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id) ON DELETE SET NULL;


--
-- Name: products products_updated_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_updated_by_foreign FOREIGN KEY (updated_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: purchase_items purchase_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchase_items
    ADD CONSTRAINT purchase_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: purchase_items purchase_items_product_model_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchase_items
    ADD CONSTRAINT purchase_items_product_model_id_foreign FOREIGN KEY (product_model_id) REFERENCES public.product_models(id) ON DELETE RESTRICT;


--
-- Name: purchase_items purchase_items_purchase_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchase_items
    ADD CONSTRAINT purchase_items_purchase_id_foreign FOREIGN KEY (purchase_id) REFERENCES public.purchases(id) ON DELETE CASCADE;


--
-- Name: purchases purchases_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT purchases_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: purchases purchases_supplier_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT purchases_supplier_id_foreign FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id) ON DELETE RESTRICT;


--
-- Name: sale_items sale_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sale_items
    ADD CONSTRAINT sale_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: sale_items sale_items_product_model_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sale_items
    ADD CONSTRAINT sale_items_product_model_id_foreign FOREIGN KEY (product_model_id) REFERENCES public.product_models(id) ON DELETE RESTRICT;


--
-- Name: sale_items sale_items_sale_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sale_items
    ADD CONSTRAINT sale_items_sale_id_foreign FOREIGN KEY (sale_id) REFERENCES public.sales(id) ON DELETE CASCADE;


--
-- Name: sales sales_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sales
    ADD CONSTRAINT sales_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: sales sales_reseller_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sales
    ADD CONSTRAINT sales_reseller_id_foreign FOREIGN KEY (reseller_id) REFERENCES public.resellers(id) ON DELETE SET NULL;


--
-- Name: sales sales_trade_in_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sales
    ADD CONSTRAINT sales_trade_in_product_id_foreign FOREIGN KEY (trade_in_product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: stock_movements stock_movements_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT stock_movements_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: stock_movements stock_movements_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT stock_movements_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: stock_movements stock_movements_product_model_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT stock_movements_product_model_id_foreign FOREIGN KEY (product_model_id) REFERENCES public.product_models(id) ON DELETE RESTRICT;


--
-- PostgreSQL database dump complete
--

\unrestrict eM44lUixLoOlapY3Ln0Ch9NLuFp5HTNfPqPzRPKsQIOqcRhBn2bMG22vYkDO7E7

--
-- PostgreSQL database dump
--

\restrict shikSfEcLii12YjbKiS3IjGOwSth5x8Tq8mn35Ja5V65OXlKyG3GSm3yqHaC5EI

-- Dumped from database version 16.13 (Ubuntu 16.13-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.13 (Ubuntu 16.13-0ubuntu0.24.04.1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
119	2026_03_11_030444_create_price_history_table	1
127	2026_03_20_002133_create_price_histories_table	2
133	0001_01_01_000000_create_users_table	3
134	0001_01_01_000001_create_cache_table	3
135	0001_01_01_000002_create_jobs_table	3
136	2026_03_11_012732_modify_users_table_add_role	3
137	2026_03_11_012752_create_resellers_table	3
138	2026_03_11_012800_create_brands_table	3
139	2026_03_11_012818_create_product_models_table	3
140	2026_03_11_023200_create_suppliers_table	3
141	2026_03_11_023202_create_products_table	3
142	2026_03_11_023203_create_stock_movements_table	3
143	2026_03_11_023204_create_sales_table	3
144	2026_03_11_023205_create_sale_items_table	3
145	2026_03_11_023206_create_payments_table	3
146	2026_03_11_023207_create_purchases_table	3
147	2026_03_11_023208_create_purchase_items_table	3
148	2026_03_11_025651_create_settings_table	3
149	2026_03_11_025949_create_activity_logs_table	3
150	2026_03_11_030444_create_price_histories_table	3
151	2026_03_11_031006_create_notifications_table	3
152	2026_03_18_000001_add_reprise_location_to_products	3
153	2026_03_18_000002_add_trade_in_to_stock_movements_type_check	3
154	2026_03_18_add_db_constraints	3
155	2026_03_19_000001_add_supplier_return_to_location_checks	3
156	2026_03_19_000002_create_product_returns_table	3
157	2026_03_19_094425_fix_products_valid_state_add_returned_to_supplier	3
158	2026_03_20_085017_rename_logo_url_to_logo_path_in_brands_table	3
159	2026_03_20_093532_rename_image_url_to_image_path_in_product_models_table	3
160	2026_03_20_235537_add_trade_in_to_products_state_check	3
\.


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 160, true);


--
-- PostgreSQL database dump complete
--

\unrestrict shikSfEcLii12YjbKiS3IjGOwSth5x8Tq8mn35Ja5V65OXlKyG3GSm3yqHaC5EI

