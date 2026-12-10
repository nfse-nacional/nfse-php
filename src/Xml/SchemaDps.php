<?php

namespace Nfse\Xml;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use InvalidArgumentException;
use Nfse\Enums\TipoAmbiente;

/**
 * Pacote de esquemas da DPS. A lista de lançamentos escolhe a versão.
 * Sem versão na chamada, a lista do ambiente escolhe o pacote pela data.
 *
 * O pacote 20261208 (leiaute 1.02, NT 009) entra por data só na homologação:
 * a Sefin Nacional de produção só aceita a versão 1.02 nos endpoints v2, e os
 * endpoints atuais seguem na 1.01 durante a transição. Em produção, quem emite
 * na 1.02 informa o pacote na chamada.
 */
final class SchemaDps
{
    /**
     * Data de lançamento, pacote e valores aceitos no atributo versao da DPS
     * (TVerNFSe). O último valor da lista é o padrão do pacote. A chave é o
     * valor de TipoAmbiente.
     *
     * @var array<array-key, list<array{0: string, 1: string, 2: list<string>}>>
     */
    private const LANCAMENTOS = [
        '1' => [
            ['09/02/2026', '20260209', ['1.00', '1.01']],
            ['07/12/2026', '20261124', ['1.00', '1.01']],
        ],
        '2' => [
            ['20/10/2026', '20261020', ['1.00', '1.01']],
            ['24/11/2026', '20261124', ['1.00', '1.01']],
            ['08/12/2026', '20261208', ['1.02']],
        ],
    ];

    public static function padrao(mixed $ambiente, ?DateTimeInterface $data = null): string
    {
        $dia = ($data ?? new DateTimeImmutable('today', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d');
        $chave = $ambiente instanceof TipoAmbiente ? $ambiente->value : (string) $ambiente;
        $lancamentos = self::LANCAMENTOS[$chave] ?? null;
        if ($lancamentos === null) {
            throw new InvalidArgumentException('Ambiente não encontrado: '.$chave);
        }

        $versao = null;
        foreach ($lancamentos as [$lancamento, $pacote]) {
            $dataLancamento = DateTimeImmutable::createFromFormat('!d/m/Y', $lancamento);
            if ($dataLancamento !== false && $dataLancamento->format('Y-m-d') <= $dia) {
                $versao = $pacote;
            }
        }

        if ($versao === null) {
            throw new InvalidArgumentException('Schema não encontrado: '.$chave);
        }

        return $versao;
    }

    public static function resolver(?string $schema, mixed $ambiente = null, ?DateTimeInterface $data = null): string
    {
        if ($schema === null || $schema === '') {
            return self::padrao($ambiente, $data);
        }

        if (! self::conhecida($schema)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$schema);
        }

        return $schema;
    }

    public static function pasta(string $versao): string
    {
        if (! self::conhecida($versao)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$versao);
        }

        $pasta = dirname(__DIR__, 2).'/references/schemas/'.$versao;
        if (! is_dir($pasta)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$versao);
        }

        return $pasta;
    }

    /**
     * Pacote cuja estrutura de DPS o pacote informado segue. A partir do
     * 20261124 os grupos da DPS são os mesmos; o 20261208 muda a versão e a
     * ordem de gDesconto.
     */
    public static function estrutura(string $versao): string
    {
        if (! self::conhecida($versao)) {
            throw new InvalidArgumentException('Schema não encontrado: '.$versao);
        }

        return $versao >= '20261124' ? '20261124' : $versao;
    }

    /**
     * Valores aceitos no atributo versao da DPS pelo TVerNFSe do pacote.
     *
     * @return list<string>
     */
    public static function versoesDps(string $versao): array
    {
        foreach (self::LANCAMENTOS as $lista) {
            foreach ($lista as [, $pacote, $versoes]) {
                if ($pacote === $versao) {
                    return $versoes;
                }
            }
        }

        throw new InvalidArgumentException('Schema não encontrado: '.$versao);
    }

    /**
     * Versão gravada no atributo versao quando a DPS não informa uma.
     */
    public static function versaoDpsPadrao(string $versao): string
    {
        $versoes = self::versoesDps($versao);

        return $versoes[count($versoes) - 1];
    }

    private static function conhecida(string $versao): bool
    {
        foreach (self::LANCAMENTOS as $lista) {
            foreach ($lista as [, $pacote]) {
                if ($pacote === $versao) {
                    return true;
                }
            }
        }

        return false;
    }
}
