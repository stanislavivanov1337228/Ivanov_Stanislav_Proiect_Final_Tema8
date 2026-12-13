<?php
declare(strict_types=1);
namespace Tests;
use PHPUnit\Framework\TestCase;
use App\Domain\WeatherCalculator;
final class WeatherCalculatorTest extends TestCase {
 public function testDewPointIsBelowTemperatureInNormalConditions(): void {$this->assertLessThan(20,WeatherCalculator::dewPoint(20,60));}
 public function testDewPointRejectsInvalidHumidity(): void {$this->expectException(\InvalidArgumentException::class);WeatherCalculator::dewPoint(20,0);}
 public function testFeelsLikeReturnsTemperatureInMildWeather(): void {$this->assertSame(20.0,WeatherCalculator::feelsLike(20,50,2));}
 public function testFeelsLikeWindChillIsLower(): void {$this->assertLessThan(0,WeatherCalculator::feelsLike(0,70,20));}
 public function testFeelsLikeHeatIndex(): void {$this->assertGreaterThan(30,WeatherCalculator::feelsLike(32,70,0));}
 public function testNormalComparisonAbove(): void {$this->assertSame('peste normă',WeatherCalculator::compareWithNormal(12,10)['status']);}
 public function testNormalComparisonBelow(): void {$this->assertSame('sub normă',WeatherCalculator::compareWithNormal(8,10)['status']);}
 public function testNormalComparisonEqual(): void {$this->assertSame(0.0,WeatherCalculator::compareWithNormal(10,10)['difference']);}
 public function testDailyMinMaxAverage(): void {$a=WeatherCalculator::monthlyAggregate([2,4,6]);$this->assertSame(2,$a['min']);$this->assertSame(6,$a['max']);$this->assertSame(4.0,$a['avg']);}
 public function testAggregateCount(): void {$this->assertSame(2,WeatherCalculator::monthlyAggregate([1,3])['count']);}
 public function testAggregateRejectsEmpty(): void {$this->expectException(\InvalidArgumentException::class);WeatherCalculator::monthlyAggregate([]);}
 public function testDewPointAtHighHumidity(): void {$this->assertGreaterThan(15,WeatherCalculator::dewPoint(20,90));}
 public function testDewPointAtLowHumidity(): void {$this->assertLessThan(5,WeatherCalculator::dewPoint(20,20));}
 public function testAggregateNegativeValues(): void {$this->assertSame(-5,WeatherCalculator::monthlyAggregate([-5,-2,-3])['min']);}
 public function testComparisonDifference(): void {$this->assertSame(2.5,WeatherCalculator::compareWithNormal(12.5,10)['difference']);}
 public function testDewPointReturnsRoundedFloat(): void {$this->assertIsFloat(WeatherCalculator::dewPoint(21.2,55));}
 public function testDetectsOutOfRangeHumidityWithArrayAny(): void {$this->assertTrue(WeatherCalculator::hasOutOfRangeHumidity([['humidity'=>50],['humidity'=>120]]));}
 public function testAcceptsValidHumidityReadings(): void {$this->assertFalse(WeatherCalculator::hasOutOfRangeHumidity([['humidity'=>50],['humidity'=>100]]));}
}
