<?php
declare(strict_types=1);
namespace App\Domain;
enum WeatherMetric:string {case Temperature='temperature';case Humidity='humidity';case Wind='wind_speed';case Precipitation='precipitation';}
