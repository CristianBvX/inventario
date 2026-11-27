<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\Asignacion;
use common\models\BajaEquipo;
use common\models\Departamentos;
use common\models\Edificios;
use common\models\Equipos;
use common\models\EstadoEquipo;
use common\models\Marcas;
use common\models\Modelos;
use common\models\TipoAlta;
use common\models\TipoBaja;
use common\models\TipoEquipo;
use common\models\User;
use Yii;
use PHPUnit\Framework\Assert;

class InventorySecurityCest
{
    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function guestCannotOpenInventoryRoutes(FunctionalTester $I)
    {
        $I->amOnRoute('/equipos/index');
        $I->seeInCurrentUrl('site%2Flogin');

        $I->amOnRoute('/asignacion/index');
        $I->seeInCurrentUrl('site%2Flogin');

        $I->amOnRoute('/prestamos/index');
        $I->seeInCurrentUrl('site%2Flogin');

        $I->amOnRoute('/baja-equipo/index');
        $I->seeInCurrentUrl('site%2Flogin');

        $I->amOnRoute('/historial-traslado/index');
        $I->seeInCurrentUrl('site%2Flogin');

        $I->amOnRoute('/movimientos-inventario/index');
        $I->seeInCurrentUrl('site%2Flogin');

        $I->amOnRoute('/reportes/index');
        $I->seeInCurrentUrl('site%2Flogin');
    }

    public function adminCanOpenInventoryRoutes(FunctionalTester $I)
    {
        $I->amOnRoute('/site/login');
        $I->submitForm('#login-form', [
            'LoginForm' => [
                'username' => 'erau',
                'password' => 'password_0',
                'rememberMe' => 1,
            ],
        ]);

        $I->amOnRoute('/equipos/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');

        $I->amOnRoute('/asignacion/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');

        $I->amOnRoute('/prestamos/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');

        $I->amOnRoute('/baja-equipo/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');

        $I->amOnRoute('/historial-traslado/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');

        $I->amOnRoute('/movimientos-inventario/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');

        $I->amOnRoute('/reportes/index');
        $I->seeResponseCodeIs(200);
        $I->dontSee('No Pasarás');
    }

    public function superUserCanCreateAndUpdateEquipment(FunctionalTester $I)
    {
        $ids = $this->ensureEquipmentCatalogs();
        $I->amLoggedInAs(User::findOne(['username' => 'super_test']));
        $numeroInventario = 'TEST-CRUD-' . uniqid();

        $I->amOnRoute('/equipos/create');
        $I->submitForm('form[action*="equipos"]', [
            'Equipos' => [
                'marca_id' => $ids['marca'],
                'modelos_id' => $ids['modelo'],
                'estado_equipo_id' => $ids['estado'],
                'tipo_equipo_id' => $ids['tipo'],
                'tipo_alta_id' => $ids['alta'],
                'numero_inventario' => $numeroInventario,
                'numero_serie' => 'SERIE-ANTES',
                'observaciones' => 'Equipo creado por la prueba funcional.',
                'especificaciones' => 'Prueba automatizada.',
            ],
        ], 'Guardar');

        $model = Equipos::find()
            ->where(['numero_inventario' => $numeroInventario])
            ->one();

        Assert::assertNotNull($model);
        Assert::assertSame('SERIE-ANTES', $model->numero_serie);

        $I->amOnRoute('/equipos/update', ['id' => $model->id]);
        $I->sendAjaxPostRequest(
            '/index-test.php?r=equipos/update&id=' . $model->id,
            [
                'Equipos' => [
                    'marca_id' => $ids['marca'],
                    'modelos_id' => $ids['modelo'],
                    'estado_equipo_id' => $ids['estado'],
                    'tipo_equipo_id' => $ids['tipo'],
                    'tipo_alta_id' => $ids['alta'],
                    'numero_inventario' => $model->numero_inventario,
                    'numero_serie' => 'SERIE-DESPUES',
                    'observaciones' => 'Equipo editado por la prueba funcional.',
                    'especificaciones' => 'Prueba automatizada actualizada.',
                ],
            ]
        );

        $model->refresh();
        Assert::assertSame('SERIE-DESPUES', $model->numero_serie);
    }

    public function superUserCanDeleteEquipmentWithoutRelations(FunctionalTester $I)
    {
        $ids = $this->ensureEquipmentCatalogs();
        $I->amLoggedInAs(User::findOne(['username' => 'super_test']));

        $model = new Equipos([
            'fecha_alta' => date('Y-m-d H:i:s'),
            'numero_inventario' => 'TEST-DELETE-' . uniqid(),
            'numero_serie' => 'DELETE-SIN-USO',
            'marca_id' => $ids['marca'],
            'modelos_id' => $ids['modelo'],
            'estado_equipo_id' => $ids['estado'],
            'tipo_equipo_id' => $ids['tipo'],
            'tipo_alta_id' => $ids['alta'],
        ]);
        Assert::assertTrue($model->save());

        $I->sendAjaxPostRequest('/index-test.php?r=equipos/delete&id=' . $model->id);
        Assert::assertNull(Equipos::findOne($model->id));
    }

    public function equipmentWithRelationsCannotBeDeleted(FunctionalTester $I)
    {
        $ids = $this->ensureEquipmentCatalogs();
        $I->amLoggedInAs(User::findOne(['username' => 'super_test']));

        $model = new Equipos([
            'fecha_alta' => date('Y-m-d H:i:s'),
            'numero_inventario' => 'TEST-ASIGNADO-' . uniqid(),
            'numero_serie' => 'ASIGNADO-PROTEGIDO',
            'marca_id' => $ids['marca'],
            'modelos_id' => $ids['modelo'],
            'estado_equipo_id' => $ids['estado'],
            'tipo_equipo_id' => $ids['tipo'],
            'tipo_alta_id' => $ids['alta'],
        ]);
        Assert::assertTrue($model->save());

        $departamento = Departamentos::find()->one();
        if (!$departamento) {
            $edificio = Edificios::find()->one();
            if (!$edificio) {
                $edificio = new Edificios([
                    'descripcion' => 'Edificio prueba funcional',
                ]);
                Assert::assertTrue($edificio->save());
            }

            $departamento = new Departamentos([
                'descripcion' => 'Departamento prueba funcional',
                'edificios_id' => $edificio->id,
            ]);
            Assert::assertTrue($departamento->save());
        }

        $asignacion = new Asignacion([
            'equipos_id' => $model->id,
            'departamentos_id' => $departamento->id,
            'fecha_asignacion' => date('Y-m-d H:i:s'),
            'observaciones' => 'Relación creada por prueba funcional.',
        ]);
        Assert::assertTrue($asignacion->save());

        $I->sendAjaxPostRequest('/index-test.php?r=equipos/delete&id=' . $model->id);
        Assert::assertNotNull(Equipos::findOne($model->id));
        Assert::assertNotNull(Asignacion::findOne(['equipos_id' => $model->id]));
    }

    public function adminCanRegisterBajaAndSuperUserCanAnnulIt(FunctionalTester $I)
    {
        $ids = $this->ensureEquipmentCatalogs();

        $tipoBaja = TipoBaja::find()->one();
        if (!$tipoBaja) {
            $tipoBaja = new TipoBaja(['descripcion' => 'Obsolescencia']);
            Assert::assertTrue($tipoBaja->save());
        }

        $model = new Equipos([
            'fecha_alta' => date('Y-m-d H:i:s'),
            'numero_inventario' => 'TEST-BAJA-' . uniqid(),
            'numero_serie' => 'BAJA-PRUEBA',
            'marca_id' => $ids['marca'],
            'modelos_id' => $ids['modelo'],
            'estado_equipo_id' => $ids['estado'],
            'tipo_equipo_id' => $ids['tipo'],
            'tipo_alta_id' => $ids['alta'],
        ]);
        Assert::assertTrue($model->save());

        $I->amLoggedInAs(User::findOne(['username' => 'erau']));
        $I->amOnRoute('/baja-equipo/create');
        $I->submitForm('form[action*="baja-equipo"]', [
            'BajaEquipo' => [
                'equipos_id' => $model->id,
                'observaciones' => 'Baja creada por prueba funcional.',
                'tipo_baja_id' => $tipoBaja->id,
                'fecha_baja' => date('Y-m-d\TH:i:s'),
            ],
        ], 'Guardar baja');

        $baja = BajaEquipo::find()->where(['equipos_id' => $model->id])->one();
        Assert::assertNotNull($baja);
        Assert::assertSame('Activa', $baja->estado_baja);

        $model->refresh();
        Assert::assertSame('Baja', $model->estadoEquipo->descripcion);

        $I->amLoggedInAs(User::findOne(['username' => 'super_test']));
        $I->sendAjaxPostRequest('/index-test.php?r=baja-equipo/delete&id=' . $baja->id);

        $baja->refresh();
        $model->refresh();
        Assert::assertSame('Anulada', $baja->estado_baja);
        Assert::assertSame('Funciona', $model->estadoEquipo->descripcion);
    }

    private function ensureEquipmentCatalogs(): array
    {
        $marca = Marcas::find()->one();
        if (!$marca) {
            $marca = new Marcas(['descripcion' => 'Marca prueba funcional']);
            if (!$marca->save()) {
                throw new \RuntimeException('No se pudo crear la marca de prueba.');
            }
        }

        $modelo = Modelos::find()->where(['marcas_id' => $marca->id])->one();
        if (!$modelo) {
            $modelo = new Modelos([
                'descripcion' => 'Modelo prueba funcional',
                'marcas_id' => $marca->id,
            ]);
            if (!$modelo->save()) {
                throw new \RuntimeException('No se pudo crear el modelo de prueba.');
            }
        }

        $estado = EstadoEquipo::find()->where(['descripcion' => 'Funciona'])->one();
        if (!$estado) {
            $estado = new EstadoEquipo(['descripcion' => 'Funciona']);
            if (!$estado->save()) {
                throw new \RuntimeException('No se pudo crear el estado de prueba.');
            }
        }

        $tipo = TipoEquipo::find()->one();
        if (!$tipo) {
            $tipo = new TipoEquipo(['descripcion' => 'Laptop']);
            if (!$tipo->save()) {
                throw new \RuntimeException('No se pudo crear el tipo de equipo de prueba.');
            }
        }

        $alta = TipoAlta::find()->one();
        if (!$alta) {
            $alta = new TipoAlta(['descripcion' => 'Compra']);
            if (!$alta->save()) {
                throw new \RuntimeException('No se pudo crear el tipo de alta de prueba.');
            }
        }

        return [
            'marca' => $marca->id,
            'modelo' => $modelo->id,
            'estado' => $estado->id,
            'tipo' => $tipo->id,
            'alta' => $alta->id,
        ];
    }
}
