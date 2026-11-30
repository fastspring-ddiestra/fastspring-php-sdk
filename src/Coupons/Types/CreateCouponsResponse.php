<?php

namespace DFS\Coupons\Types;

use DFS\Core\Json\JsonSerializableType;
use DFS\Types\UpsertSuccessResponse;
use DFS\Types\CouponErrorResponse;
use Exception;

class CreateCouponsResponse extends JsonSerializableType
{
    /**
     * @var (
     *    'success'
     *   |'error'
     *   |'_unknown'
     * ) $result
     */
    public readonly string $result;

    /**
     * @var (
     *    UpsertSuccessResponse
     *   |CouponErrorResponse
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   result: (
     *    'success'
     *   |'error'
     *   |'_unknown'
     * ),
     *   value: (
     *    UpsertSuccessResponse
     *   |CouponErrorResponse
     *   |mixed
     * ),
     * } $values
     */
    private function __construct(
        array $values,
    ) {
        $this->result = $values['result'];
        $this->value = $values['value'];
    }

    /**
     * @param UpsertSuccessResponse $success
     * @return CreateCouponsResponse
     */
    public static function success(UpsertSuccessResponse $success): CreateCouponsResponse
    {
        return new CreateCouponsResponse([
            'result' => 'success',
            'value' => $success,
        ]);
    }

    /**
     * @param CouponErrorResponse $error
     * @return CreateCouponsResponse
     */
    public static function error(CouponErrorResponse $error): CreateCouponsResponse
    {
        return new CreateCouponsResponse([
            'result' => 'error',
            'value' => $error,
        ]);
    }

    /**
     * @return bool
     */
    public function isSuccess(): bool
    {
        return $this->value instanceof UpsertSuccessResponse && $this->result === 'success';
    }

    /**
     * @return UpsertSuccessResponse
     */
    public function asSuccess(): UpsertSuccessResponse
    {
        if (!($this->value instanceof UpsertSuccessResponse && $this->result === 'success')) {
            throw new Exception(
                "Expected success; got " . $this->result . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isError(): bool
    {
        return $this->value instanceof CouponErrorResponse && $this->result === 'error';
    }

    /**
     * @return CouponErrorResponse
     */
    public function asError(): CouponErrorResponse
    {
        if (!($this->value instanceof CouponErrorResponse && $this->result === 'error')) {
            throw new Exception(
                "Expected error; got " . $this->result . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        $result = [];
        $result['result'] = $this->result;

        $base = parent::jsonSerialize();
        $result = array_merge($base, $result);

        switch ($this->result) {
            case 'success':
                $value = $this->asSuccess()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'error':
                $value = $this->asError()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case '_unknown':
            default:
                if (is_null($this->value)) {
                    break;
                }
                if ($this->value instanceof JsonSerializableType) {
                    $value = $this->value->jsonSerialize();
                    $result = array_merge($value, $result);
                } elseif (is_array($this->value)) {
                    $result = array_merge($this->value, $result);
                }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function jsonDeserialize(array $data): static
    {
        $args = [];
        if (!array_key_exists('result', $data)) {
            throw new Exception(
                "JSON data is missing property 'result'",
            );
        }
        $result = $data['result'];
        if (!(is_string($result))) {
            throw new Exception(
                "Expected property 'result' in JSON data to be string, instead received " . get_debug_type($data['result']),
            );
        }

        $args['result'] = $result;
        switch ($result) {
            case 'success':
                $args['value'] = UpsertSuccessResponse::jsonDeserialize($data);
                break;
            case 'error':
                $args['value'] = CouponErrorResponse::jsonDeserialize($data);
                break;
            case '_unknown':
            default:
                $args['result'] = '_unknown';
                $args['value'] = $data;
        }

        // @phpstan-ignore-next-line
        return new static($args);
    }
}
