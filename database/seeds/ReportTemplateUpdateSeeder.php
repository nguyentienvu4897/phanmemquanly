<?php

use Illuminate\Database\Seeder;
use App\Model\Common\ReportTemplate;
class ReportTemplateUpdateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (ReportTemplate::getTemplatesUpdate() as $template) {
            if (!ReportTemplate::find($template)) {
                switch ($template) {
                    case ReportTemplate::BEIJING_JINTAIHANDA:
                        $code = "BEIJING_JINTAIHANDA";
                        $name = "BEIJING JINTAIHANDA";
                        break;
                    case ReportTemplate::CHANGSHU_TONGRUN:
                        $code = "CHANGSHU_TONGRUN";
                        $name = "CHANGSHU TONGRUN";
                        break;
                    case ReportTemplate::DECAR_AUTOMOTIVE:
                        $code = "DECAR_AUTOMOTIVE";
                        $name = "DECAR AUTOMOTIVE";
                        break;
                    case ReportTemplate::GUANGZHOU_JINGJIA:
                        $code = "GUANGZHOU_JINGJIA";
                        $name = "GUANGZHOU JINGJIA";
                        break;
                    case ReportTemplate::GZ_GUANGLI_EFE:
                        $code = "GZ_GUANGLI_EFE";
                        $name = "GZ GUANGLI EFE";
                        break;
                    case ReportTemplate::HANGZHOU_HOTA:
                        $code = "HANGZHOU_HOTA";
                        $name = "HANGZHOU HOTA";
                        break;
                    case ReportTemplate::JONNESWAY:
                        $code = "JONNESWAY";
                        $name = "JONNESWAY";
                        break;
                    case ReportTemplate::KINGDA_IMPORT_EXPORT:
                        $code = "KINGDA_IMPORT_EXPORT";
                        $name = "KINGDA IMPORT & EXPORT";
                        break;
                    case ReportTemplate::LUTIAN_MACHINERY:
                        $code = "LUTIAN_MACHINERY";
                        $name = "LUTIAN MACHINERY";
                        break;
                    case ReportTemplate::MITEC_WELDING:
                        $code = "MITEC_WELDING";
                        $name = "MITEC WELDING";
                        break;
                    case ReportTemplate::NAN_NING_NEW_PHOENIX:
                        $code = "NAN_NING_NEW_PHOENIX";
                        $name = "NAN NING NEW PHOENIX";
                        break;
                    case ReportTemplate::QINGDAO_MUTRADE:
                        $code = "QINGDAO_MUTRADE";
                        $name = "QINGDAO MUTRADE";
                        break;
                    case ReportTemplate::RIZHAO_DOOCAR:
                        $code = "RIZHAO_DOOCAR";
                        $name = "RIZHAO DOOCAR";
                        break;
                    case ReportTemplate::SUNRISEWEILDING:
                        $code = "SUNRISEWEILDING";
                        $name = "SUNRISEWEILDING";
                        break;
                    case ReportTemplate::TAIZHOU_HENGKE:
                        $code = "TAIZHOU_HENGKE";
                        $name = "TAIZHOU HENGKE";
                        break;
                    case ReportTemplate::TAIZHOU_MINGYU:
                        $code = "TAIZHOU_MINGYU";
                        $name = "TAIZHOU MINGYU";
                        break;
                    case ReportTemplate::TIANJIN_WODON:
                        $code = "TIANJIN_WODON";
                        $name = "TIANJIN WODON";
                        break;
                    case ReportTemplate::WUHU_GAOCHANG:
                        $code = "WUHU_GAOCHANG";
                        $name = "WUHU GAOCHANG WODON";
                        break;
                    case ReportTemplate::YANCHENG_ZHONGDA_SANKYO:
                        $code = "YANCHENG_ZHONGDA_SANKYO";
                        $name = "YANCHENG ZHONGDA SANKYO WODON";
                        break;
                    case ReportTemplate::AUTORPO_0221:
                        $code = "AUTORPO_0221";
                        $name = "AUTORPO 0221";
                        break;
                    case ReportTemplate::AVL:
                        $code = "AVL";
                        $name = "AVL";
                        break;
                    case ReportTemplate::BETAG_0421_01:
                        $code = "BETAG_0421_01";
                        $name = "BETAG 0421.01";
                        break;
                    case ReportTemplate::BGS_0920_RV:
                        $code = "BGS_0920_RV";
                        $name = "BGS 0920 RV";
                        break;
                    case ReportTemplate::CARDIV_0321_CF:
                        $code = "CARDIV_0321_CF";
                        $name = "CARDIV 0321 CF";
                        break;
                    case ReportTemplate::COMEC_0321:
                        $code = "COMEC_0321";
                        $name = "COMEC 0321";
                        break;
                    case ReportTemplate::DEASUNG_0221:
                        $code = "DEASUNG_0221";
                        $name = "DEASUNG_0221";
                        break;
                    case ReportTemplate::ECOTECNICS_1020_HCM_AGGIORNATO:
                        $code = "ECOTECNICS_1020_HCM_AGGIORNATO";
                        $name = "ECOTECNICS 1020 HCM AGGIORNATO";
                        break;
                    case ReportTemplate::ENVIROCLEAN_OPUS_STENHOJ:
                        $code = "ENVIROCLEAN_OPUS_STENHOJ";
                        $name = "ENVIROCLEAN OPUS STENHOJ";
                        break;
                    case ReportTemplate::EZDS_0121:
                        $code = "EZDS_0121";
                        $name = "EZDS 0121";
                        break;
                    case ReportTemplate::GL_DE_0920_HCM_RV:
                        $code = "GL_DE_0920_HCM_RV";
                        $name = "GL-DE 0920-HCM RV";
                        break;
                    case ReportTemplate::GROZ0321:
                        $code = "GROZ0321";
                        $name = "GROZ0321";
                        break;
                    case ReportTemplate::HAZET_0221:
                        $code = "HAZET_0221";
                        $name = "HAZET 0221";
                        break;
                    case ReportTemplate::KOENG_0221:
                        $code = "KOENG_0221";
                        $name = "KOENG 0221";
                        break;
                    case ReportTemplate::KOWA_TL_0321:
                        $code = "KOWA_TL_0321";
                        $name = "KOWA TL 0321";
                        break;
                    case ReportTemplate::MULLER_0321_RV:
                        $code = "MULLER_0321_RV";
                        $name = "MULLER 0321 RV";
                        break;
                    case ReportTemplate::SAMOA_0319:
                        $code = "SAMOA_0319";
                        $name = "SAMOA 0319";
                        break;
                    case ReportTemplate::SHINWA_TL_0221:
                        $code = "SHINWA_TL_0221";
                        $name = "SHINWA TL 0221";
                        break;
                    case ReportTemplate::SNAPON_SINGAPORES:
                        $code = "SNAPON_SINGAPORES";
                        $name = "SNAPON SINGAPORES";
                        break;
                    case ReportTemplate::SPANESI_0421_01:
                        $code = "SPANESI_0421_01";
                        $name = "SPANESI 0421.01";
                        break;
                    case ReportTemplate::THAISENG_0421:
                        $code = "THAISENG_0421";
                        $name = "THAISENG 0421";
                        break;

                    case ReportTemplate::BANZAI:
                        $code = "BANZAI";
                        $name = "BANZAI";
                        break;
                    case ReportTemplate::CALS_0421_HP:
                        $code = "CALS_0421_HP";
                        $name = "CALS 0421 HP";
                        break;
                    case ReportTemplate::CORGHI_0421_HP:
                        $code = "CORGHI_0421_HP";
                        $name = "CORGHI 0421 HP";
                        break;
                    case ReportTemplate::MAFRA_1120:
                        $code = "MAFRA_1120";
                        $name = "MAFRA 1120";
                        break;
                    case ReportTemplate::NICOTRA:
                        $code = "NICOTRA";
                        $name = "NICOTRA";
                        break;
                    case ReportTemplate::RAV_1120_HCM:
                        $code = "RAV_1120_HCM";
                        $name = "RAV 1120 HCM";
                        break;
                    case ReportTemplate::REKEN_0121_HP:
                        $code = "REKEN_0121_HP";
                        $name = "REKEN 0121 HP";
                        break;
                    case ReportTemplate::SAIMA_0321_HP:
                        $code = "SAIMA_0321_HP";
                        $name = "SAIMA 0321 HP";
                        break;
                    case ReportTemplate::SANHESHENG_0121_HP:
                        $code = "SANHESHENG_0121_HP";
                        $name = "SANHESHENG 0121 HP";
                        break;
                    case ReportTemplate::SP_AIR_0221_1:
                        $code = "SP_AIR_0221_1";
                        $name = "SP AIR 0221.1";
                        break;
                    case ReportTemplate::SPIN:
                        $code = "SPIN";
                        $name = "SPIN";
                        break;
                    case ReportTemplate::TECNA_0320:
                        $code = "TECNA_0320";
                        $name = "TECNA 0320";
                        break;
                    case ReportTemplate::TELWIN_0121:
                        $code = "TELWIN_0121";
                        $name = "TELWIN 0121";
                        break;
                    default:
                        $code = "UNKNOW";
                        $name = "UNKNOW";
                        break;
                }

                ReportTemplate::create([
                    'id' => $template,
                    'code' => $code,
                    'name' => $name,
                    'template' => '',
                    'example' => '',
                    'created_by'=> 13
                ]);
            }
        }
    }
}
