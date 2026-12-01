<?php

namespace Nfse\Tests\Unit\Xml;

use Nfse\Dto\Nfse\DpsData;
use Nfse\Support\IdGenerator;
use Nfse\Xml\DpsXmlBuilder;

it('grava vDedRed e gReeRepRes no pacote 20260209', function () {
    $dps = new DpsData([
        '@attributes' => ['versao' => '1.01'],
        'infDPS' => [
            '@attributes' => ['Id' => IdGenerator::generateDpsId('12345678000199', '3550308', '1', '1001')],
            'tpAmb' => 1,
            'dhEmi' => '2026-11-26T10:00:00-03:00',
            'verAplic' => '1.0',
            'serie' => '1',
            'nDPS' => '1001',
            'dCompet' => '2026-11-26',
            'tpEmit' => 1,
            'cLocEmi' => '3550308',
            'prest' => [
                'CNPJ' => '12345678000199',
                'regTrib' => [
                    'opSimpNac' => 1,
                    'regEspTrib' => 0,
                ],
            ],
            'serv' => [
                'locPrest' => ['cLocPrestacao' => '3550308'],
                'cServ' => [
                    'cTribNac' => '010201',
                    'xDescServ' => 'Analise de sistemas',
                    'cNBS' => '115031000',
                ],
            ],
            'valores' => [
                'vServPrest' => ['vServ' => 100.00],
                'vDedRed' => ['vDR' => 10.00],
                'trib' => [
                    'tribMun' => [
                        'tribISSQN' => 1,
                        'tpRetISSQN' => 1,
                    ],
                    'totTrib' => ['indTotTrib' => 0],
                ],
            ],
            'IBSCBS' => [
                'finNFSe' => '0',
                'cIndOp' => '100301',
                'indDest' => 0,
                'valores' => [
                    'gReeRepRes' => [
                        'documentos' => [[
                            'docOutro' => [
                                'nDoc' => '123',
                                'xDoc' => 'Recibo',
                            ],
                            'dtEmiDoc' => '2026-02-01',
                            'dtCompDoc' => '2026-02-01',
                            'tpReeRepRes' => '01',
                            'vlrReeRepRes' => 10.00,
                        ]],
                    ],
                    'trib' => [
                        'CST' => '000',
                        'cClassTrib' => '000001',
                    ],
                ],
            ],
        ],
    ]);

    $xml = (new DpsXmlBuilder('20260209'))->build($dps);

    expect($xml)->toContain('<vDedRed><vDR>10.00</vDR></vDedRed>')
        ->and($xml)->toContain('<gReeRepRes><documentos><docOutro><nDoc>123</nDoc><xDoc>Recibo</xDoc></docOutro>')
        ->and($xml)->toContain('<xDescServ>Analise de sistemas</xDescServ><cNBS>115031000</cNBS>')
        ->and($xml)->toContain('<IBSCBS><finNFSe>0</finNFSe><cIndOp>100301</cIndOp><indDest>0</indDest>')
        ->and($xml)->toContain('<gIBSCBS><CST>000</CST><cClassTrib>000001</cClassTrib></gIBSCBS>')
        ->and($xml)->toContain('<tpEmit>1</tpEmit><cLocEmi>3550308</cLocEmi>')
        ->and($xml)->not->toContain('<vAjusteBC>')
        ->and($xml)->not->toContain('<bensMoveis>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

it('grava a NFS-e municipal antiga no documento de dedução', function () {
    $dps = new DpsData([
        '@attributes' => ['versao' => '1.01'],
        'infDPS' => [
            '@attributes' => ['Id' => IdGenerator::generateDpsId('12345678000199', '3550308', '1', '1002')],
            'tpAmb' => 1,
            'dhEmi' => '2026-11-26T10:00:00-03:00',
            'verAplic' => '1.0',
            'serie' => '1',
            'nDPS' => '1002',
            'dCompet' => '2026-11-26',
            'tpEmit' => 1,
            'cLocEmi' => '3550308',
            'prest' => [
                'CNPJ' => '12345678000199',
                'regTrib' => [
                    'opSimpNac' => 1,
                    'regEspTrib' => 0,
                ],
            ],
            'serv' => [
                'locPrest' => ['cLocPrestacao' => '3550308'],
                'cServ' => [
                    'cTribNac' => '010201',
                    'xDescServ' => 'Analise de sistemas',
                    'cNBS' => '115031000',
                ],
            ],
            'valores' => [
                'vServPrest' => ['vServ' => 100.00],
                'vDedRed' => [
                    'documentos' => [[
                        'NFSeMun' => [
                            'cMunNFSeMun' => '3550308',
                            'nNFSeMun' => '000000000000123',
                            'cVerifNFSeMun' => 'ABC123',
                        ],
                        'tpDedRed' => '1',
                        'dtEmiDoc' => '2026-02-01',
                        'vDedutivelRedutivel' => 10.00,
                        'vDeducaoReducao' => 10.00,
                    ]],
                ],
                'trib' => [
                    'tribMun' => [
                        'tribISSQN' => 1,
                        'tpRetISSQN' => 1,
                    ],
                    'totTrib' => ['indTotTrib' => 0],
                ],
            ],
            'IBSCBS' => [
                'finNFSe' => '0',
                'cIndOp' => '100301',
                'indDest' => 0,
                'valores' => [
                    'trib' => [
                        'CST' => '000',
                        'cClassTrib' => '000001',
                    ],
                ],
            ],
        ],
    ]);

    $xml = (new DpsXmlBuilder('20260209'))->build($dps);

    expect($xml)->toContain('<NFSeMun><cMunNFSeMun>3550308</cMunNFSeMun><nNFSeMun>000000000000123</nNFSeMun><cVerifNFSeMun>ABC123</cVerifNFSeMun></NFSeMun>')
        ->and($xml)->not->toContain('<chNFSe>')
        ->and($xml)->not->toContain('<chNFe>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});

it('grava a NF ou NFS não eletrônica no documento de dedução', function () {
    $dps = new DpsData([
        '@attributes' => ['versao' => '1.01'],
        'infDPS' => [
            '@attributes' => ['Id' => IdGenerator::generateDpsId('12345678000199', '3550308', '1', '1003')],
            'tpAmb' => 1,
            'dhEmi' => '2026-11-26T10:00:00-03:00',
            'verAplic' => '1.0',
            'serie' => '1',
            'nDPS' => '1003',
            'dCompet' => '2026-11-26',
            'tpEmit' => 1,
            'cLocEmi' => '3550308',
            'prest' => [
                'CNPJ' => '12345678000199',
                'regTrib' => [
                    'opSimpNac' => 1,
                    'regEspTrib' => 0,
                ],
            ],
            'serv' => [
                'locPrest' => ['cLocPrestacao' => '3550308'],
                'cServ' => [
                    'cTribNac' => '010201',
                    'xDescServ' => 'Analise de sistemas',
                    'cNBS' => '115031000',
                ],
            ],
            'valores' => [
                'vServPrest' => ['vServ' => 100.00],
                'vDedRed' => [
                    'documentos' => [[
                        'NFNFS' => [
                            'nNFS' => '0000123',
                            'modNFS' => '000000000000001',
                            'serieNFS' => 'A1',
                        ],
                        'tpDedRed' => '1',
                        'dtEmiDoc' => '2026-02-01',
                        'vDedutivelRedutivel' => 10.00,
                        'vDeducaoReducao' => 10.00,
                    ]],
                ],
                'trib' => [
                    'tribMun' => [
                        'tribISSQN' => 1,
                        'tpRetISSQN' => 1,
                    ],
                    'totTrib' => ['indTotTrib' => 0],
                ],
            ],
            'IBSCBS' => [
                'finNFSe' => '0',
                'cIndOp' => '100301',
                'indDest' => 0,
                'valores' => [
                    'trib' => [
                        'CST' => '000',
                        'cClassTrib' => '000001',
                    ],
                ],
            ],
        ],
    ]);

    $xml = (new DpsXmlBuilder('20260209'))->build($dps);

    expect($xml)->toContain('<NFNFS><nNFS>0000123</nNFS><modNFS>000000000000001</modNFS><serieNFS>A1</serieNFS></NFNFS>')
        ->and($xml)->not->toContain('<chNFSe>')
        ->and($xml)->not->toContain('<chNFe>')
        ->and(validarContraSchema($xml, 'DPS_v1.01.xsd', '20260209'))->toBeTrue();
});
