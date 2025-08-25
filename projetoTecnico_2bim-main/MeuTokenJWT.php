<?php
// filepath: c:\xampp\htdocs\projetoTecnico_2bim-main\projetoTecnico_2bim-main\MeuTokenJWT.php

require_once __DIR__ . '/vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\ExpiredException;

class MeuTokenJWT
{
    // Constantes estáticas
    private const KEY = "x9S4q0v+V0IjvHkG20uAxaHx1ijj+q1HWjHKv+ohxp/oK+77qyXkVj/l4QYHHTF3";
    private const ALGORITHM = 'HS256';
    private const TYPE = 'JWT';

    private stdClass $payload;
    private string $iss;
    private string $aud;
    private string $sub;
    private int $duration;

    public function __construct(
        stdClass $payload = new stdClass(),
        string $iss = 'http://localhost',
        string $aud = 'http://localhost',
        string $sub = 'acesso_sistema',
        int $duration = 3600 * 24 * 30 // 30 dias
    ) {
        $this->payload = $payload;
        $this->iss = $iss;
        $this->aud = $aud;
        $this->sub = $sub;
        $this->duration = $duration;
    }

    public function gerarToken(stdClass $claims): string
    {
        $objHeaders = new stdClass();
        $objHeaders->alg = self::ALGORITHM;
        $objHeaders->typ = self::TYPE;

        $objPayload = new stdClass();
        $objPayload->iss = $this->iss;
        $objPayload->aud = $this->aud;
        $objPayload->sub = $this->sub;
        $objPayload->iat = time();
        $objPayload->exp = time() + $this->duration;
        $objPayload->nbf = time();
        $objPayload->jti = bin2hex(random_bytes(16));

        // Public Claims
        $objPayload->public = new stdClass();
        $objPayload->public->name = $claims->name;
        $objPayload->public->email = $claims->email;
        $objPayload->public->role = $claims->role;

        // Private Claims
        $objPayload->private = new stdClass();
        $objPayload->private->idFuncionario = $claims->idFuncionario;

        return JWT::encode(
            payload: (array) $objPayload,
            key: self::KEY,
            alg: self::ALGORITHM,
            keyId: null,
            head: (array) $objHeaders
        );
    }

    public function validateToken(string $stringToken): bool
    {
        if (empty($stringToken)) {
            return false;
        }

        // Verifica se o token tem o padrão "caracteres.caracteres.caracteres"
        $padrao = '/^[A-Za-z0-9-_]+\.[A-Za-z0-9-_]+\.[A-Za-z0-9-_]+$/';
        if (!preg_match($padrao, $stringToken)) {
            return false;
        }

        $token = str_replace(["Bearer ", " "], "", $stringToken);

        try {
            $payloadValido = JWT::decode(
                jwt: $token,
                keyOrKeyArray: new Key(keyMaterial: self::KEY, algorithm: self::ALGORITHM)
            );
            $this->setPayload($payloadValido);
            return true;
        } catch (
            SignatureInvalidException |
            \Firebase\JWT\BeforeValidException |
            ExpiredException |
            InvalidArgumentException |
            DomainException |
            UnexpectedValueException |
            Exception $e
        ) {
            return false;
        }
    }

    public function getPayload(): ?stdClass
    {
        return $this->payload;
    }

    public function setPayload(stdClass $payload): self
    {
        $this->payload = $payload;
        return $this;
    }
}