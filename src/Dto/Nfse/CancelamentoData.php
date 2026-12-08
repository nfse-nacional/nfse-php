<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;
use Spatie\DataTransferObject\Attributes\MapFrom;

class CancelamentoData extends Dto
{
    /** Literal exato do enum xDesc em TE101101 (tiposEventos_v1.01.xsd). */
    public const DESCRICAO_XML = 'Cancelamento de NFS-e';

    #[MapFrom('xDesc')]
    public ?string $descricao = null;

    #[MapFrom('cMotivo')]
    public ?string $codigoMotivo = null;

    #[MapFrom('xMotivo')]
    public ?string $motivo = null;
}
