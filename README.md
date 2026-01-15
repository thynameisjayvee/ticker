# Ticker

A Laravel application that automatically fetches and stores Bitcoin (BTC-USDT) market ticker data from the Coinbase Exchange API. The application collects market data every 10 minutes, including ask/bid prices, volume, and trade information, and calculates price differences for analysis.

## Features

- 📊 Fetches real-time BTC-USDT ticker data from Coinbase Exchange API
- 💾 Stores market tick data including ask, bid, price, volume, and trade information
- 📈 Automatically calculates ask-bid, ask-price, and bid-price differences
- ⏱️ Scheduled data collection every 10 minutes
- 🔄 Queue-based job processing for reliable data storage

## Requirements

- **Docker** - Container platform for running the application
- **Laravel Sail** - Docker-based development environment for Laravel

## Installation

Follow these steps to set up the ticker application:

### 1. Install Dependencies

Run the following command to install Composer dependencies using Docker:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

### 2. Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

### 3. Update Database Credentials

Open the `.env` file and replace the database credentials with:

```
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. Start Docker Containers

At the project root, run the following command to start Laravel Sail:

```bash
./vendor/bin/sail up -d
```

This will start all the necessary Docker containers in detached mode.

### 5. Generate Application Key

Generate the Laravel application encryption key:

```bash
./vendor/bin/sail artisan key:generate
```

### 6. Run Database Migrations

Execute the database migrations to create the required tables:

```bash
./vendor/bin/sail artisan migrate
```

### 6. Initialize Market Tick

Store the first market tick record:

```bash
./vendor/bin/sail artisan market-tick:initialize
```

### 7. Start Queue Worker

Start the queue worker to process jobs:

```bash
./vendor/bin/sail artisan queue:work
```

### 8. Start Scheduler (In a Separate Terminal)

Open a new terminal window and start the Laravel scheduler:

```bash
./vendor/bin/sail artisan schedule:work
```

### 9. Access the Application

Once all services are running, open your web browser and navigate to:

```
http://localhost
```

The application will be accessible on port 80 (default HTTP port).

## Usage

Once all services are running:

- The scheduler will automatically fetch market tick data every 10 minutes
- Data is queued and processed by the queue worker
- All market data is stored in the database with calculated price differences

## Architecture

- **Job**: `StoreMarketTickJob` - Handles API requests and data storage
- **Model**: `MarketTick` - Manages market tick data and calculations
- **Command**: `InitializeMarketTickCommand` - Stores the initial market tick record
- **Schedule**: Runs every 10 minutes via Laravel's task scheduler

## API Endpoint

The application fetches data from:
```
https://api.exchange.coinbase.com/products/BTC-USDT/ticker
```

## Data Stored

Each market tick record includes:
- Ask price
- Bid price
- Current price
- Volume
- Trade ID
- Size
- Time
- RFQ Volume
- Ask-Bid difference (calculated)
- Ask-Price difference (calculated)
- Bid-Price difference (calculated)

## Stopping the Application

To stop all Docker containers:

```bash
./vendor/bin/sail down
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
