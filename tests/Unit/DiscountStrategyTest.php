<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\Coupon;
use App\Service\CouponService;
use App\Strategy\FixedDiscount;
use App\Strategy\PercentageDiscount;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeCouponRepository;
use App\Exception\ValidationException;

/** İzlenebilirlik: UC-06, FR06 */
final class DiscountStrategyTest extends TestCase
{
    public function testPercentageRoundsToTwoDecimals(): void
    {
        $this->assertSame(3.33, (new PercentageDiscount(10))->calculate(33.33));
    }

    public function testPercentageAbove100IsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new PercentageDiscount(101);
    }

    public function testFixedIsCappedAtSubtotal(): void
    {
        $this->assertSame(40.0, (new FixedDiscount(100))->calculate(40.0));
    }

    public function testServiceCreatesCouponAndNormalizesCode(): void
    {
        $service = new CouponService(new FakeCouponRepository());
        $this->assertSame('YAZ25', $service->create(' yaz25 ', 'percent', 25)->code);
    }

    public function testServiceRejectsDuplicateAndInvalidCoupons(): void
    {
        $repo = new FakeCouponRepository();
        $repo->add(new Coupon(0, 'YAZ25', 'percent', 25));
        $service = new CouponService($repo);

        foreach ([['yaz25', 'percent', 5], ['AB', 'percent', 5], ['TAMAM', 'percent', 0], ['TAMAM', 'fixed', -1]] as [$c, $t, $v]) {
            try {
                $service->create($c, $t, (float) $v);
                $this->fail("$c/$t/$v reddedilmeliydi");
            } catch (ValidationException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
