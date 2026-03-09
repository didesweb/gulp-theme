<?php

    if ( ! defined( 'ABSPATH' ) ) { exit; }

    class Calendar {
      private $festivos = [];
      private $sinFirma = [];

      private $meses = [
        1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril", 5 => "Mayo", 6 => "Junio",
        7 => "Julio", 8 => "Agosto", 9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
      ];

      public function __construct($festivos, $sinFirma = []) {
          $this->festivos = $festivos;
          $this->sinFirma = $sinFirma;
      }

      public function renderYear($year) {
        echo '<div class="calendario-ano d-f fxw-w m-ng-5">';
        for ($month = 1; $month <= 12; $month++) {
          $this->renderMonth($year, $month);
        }
        echo '</div>';
      }

      private function renderMonth($year, $month) {
          $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
          $firstDay = date('N', strtotime("$year-$month-01"));

          echo '<div class="mes col-12 col-sm-6 col-lg-4 px-5 my-5">';
          echo '<div class="shadow-3 h-100 p-15">';
          echo '<p class="fz-12 fw-600 ta-c tt-u">' . $this->meses[$month] . '</p>';
          echo '<table class="fz-10 w-100">';
          echo '<tr><th class="fw-600 c-brown">L</th><th class="fw-600 c-brown">M</th><th class="fw-600 c-brown">X</th><th class="fw-600 c-brown">J</th><th class="fw-600 c-brown">V</th><th class="fw-600 c-brown">S</th><th class="fw-600 c-brown">D</th></tr>';

          for ($i = 1; $i < $firstDay; $i++) {
              echo '<td></td>';
          }

          $hoy = date('Y-m-d'); // Fecha actual

          for ($day = 1; $day <= $daysInMonth; $day++) {
              $fechaActual = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);

              $esFestivo = array_search($fechaActual, array_column($this->festivos, 'fecha')) !== false;
              $esSinFirma = array_search($fechaActual, array_column($this->sinFirma, 'fecha_sin_firma')) !== false;
              $diaSemana = date('N', strtotime($fechaActual)); // 6 = Sábado, 7 = Domingo
              $esFinDeSemana = ($diaSemana == 6 || $diaSemana == 7);
              $esFechaPasada = strtotime($fechaActual) < strtotime($hoy);
              $esDiaActual = $fechaActual === $hoy;

              // Construir array de clases
              $clases = [];
              if ($esFestivo) $clases[] = 'festivo';
              if ($esSinFirma) $clases[] = 'dia-sin-firma';
              if ($esFinDeSemana) $clases[] = 'fin-de-semana';
              if ($esFechaPasada) $clases[] = 'fecha-pasada';
              if ($esDiaActual) $clases[] = 'dia-actual';

              $claseFinal = !empty($clases) ? 'class="' . implode(' ', $clases) . '"' : '';
              $dataattr = 'data-date="' . str_pad($day, 2, '0', STR_PAD_LEFT) . '-' . $month . '-' . $year . '"';

              echo "<td $claseFinal $dataattr><span $claseFinal>$day</span></td>";

              if (($day + $firstDay - 1) % 7 == 0) {
                  echo '</tr><tr>';
              }
          }


          echo '</tr>';
          echo '</table>';
          echo '</div>';
          echo '</div>';
      }
    }
?>