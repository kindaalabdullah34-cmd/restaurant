# Restaurant Order Dashboard

A PHP procedural programming task for analyzing restaurant orders and generating a daily operational dashboard.

## Overview

This project processes restaurant order data using PHP arrays, loops, functions, and built-in array functions.

The application provides useful daily statistics for restaurant management, including order statuses, revenue, driver performance, delivery queue, and best-selling items.

## Features

* 📊 Order status dashboard

  * Total orders
  * Delivered orders
  * Pending orders
  * Cancelled orders

* 💰 Financial analysis

  * Revenue from delivered orders
  * Cancelled order value
  * Pending order value

* 🚗 Driver performance

  * Delivered orders per driver
  * Total delivered value per driver
  * Dynamic top-driver detection

* 🚨 Urgent delivery queue

  * Filters pending orders
  * Sorts orders by delivery time
  * Displays customer, driver, time, and order value

* 🍔 Best-selling items

  * Counts items from delivered orders
  * Sorts results by quantity using `arsort()`

## Technologies

* PHP
* PHP Arrays
* `foreach`
* Functions
* `usort()`
* `arsort()`
* `array_count_values()`
* `PHP_EOL`

## Project Structure

```text
restaurant/
└── restaurant.php
```

## How to Run

Make sure PHP is installed on your system.

Run the following command from the project directory:

```bash
php restaurant.php
```

The application will print the dashboard and analysis results directly in the terminal.

## Key Concepts Demonstrated

This project focuses on practical PHP fundamentals:

* Working with indexed and associative arrays
* Nested arrays
* Conditional logic
* Iterating through data with loops
* Aggregating numerical data
* Sorting arrays
* Creating reusable functions
* Dynamic data processing without hardcoding results

## Note

The original `$orders` and `$drivers` datasets are intentionally kept unchanged as required by the task.
