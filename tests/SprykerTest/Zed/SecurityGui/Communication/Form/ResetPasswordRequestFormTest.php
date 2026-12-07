<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityGui\Communication\Form;

use Codeception\Test\Unit;
use Spryker\Zed\SecurityGui\Communication\Form\ResetPasswordRequestForm;
use Spryker\Zed\SecurityGui\SecurityGuiDependencyProvider;
use Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserPasswordResetRequestFormExpanderPluginInterface;
use SprykerTest\Zed\SecurityGui\SecurityGuiCommunicationTester;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityGui
 * @group Communication
 * @group Form
 * @group ResetPasswordRequestFormTest
 * Add your own group annotations below this line
 */
class ResetPasswordRequestFormTest extends Unit
{
    protected const string FIELD_CAPTCHA = 'captcha';

    protected SecurityGuiCommunicationTester $tester;

    public function testBuildFormAddsFieldOfUserPasswordResetRequestFormExpanderPluginBeforeSubmitField(): void
    {
        // Arrange
        $this->tester->setDependency(SecurityGuiDependencyProvider::PLUGINS_USER_PASSWORD_RESET_REQUEST_FORM_EXPANDER, [
            $this->createCaptchaFieldExpanderPlugin(),
        ]);

        // Act
        $form = $this->createResetPasswordRequestForm();

        // Assert
        $this->assertSame(
            [ResetPasswordRequestForm::FIELD_EMAIL, static::FIELD_CAPTCHA, ResetPasswordRequestForm::FIELD_SUBMIT],
            array_keys($form->all()),
        );
    }

    public function testBuildFormKeepsFieldsWhenNoUserPasswordResetRequestFormExpanderPluginIsRegistered(): void
    {
        // Arrange
        $this->tester->setDependency(SecurityGuiDependencyProvider::PLUGINS_USER_PASSWORD_RESET_REQUEST_FORM_EXPANDER, []);

        // Act
        $form = $this->createResetPasswordRequestForm();

        // Assert
        $this->assertSame(
            [ResetPasswordRequestForm::FIELD_EMAIL, ResetPasswordRequestForm::FIELD_SUBMIT],
            array_keys($form->all()),
        );
    }

    /**
     * @return \Symfony\Component\Form\FormInterface<mixed>
     */
    protected function createResetPasswordRequestForm(): FormInterface
    {
        $resetPasswordRequestFormMock = $this->getMockBuilder(ResetPasswordRequestForm::class)
            ->onlyMethods(['getFactory'])
            ->getMock();
        $resetPasswordRequestFormMock->method('getFactory')->willReturn($this->tester->getFactory());

        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addType($resetPasswordRequestFormMock)
            ->getFormFactory()
            ->create($resetPasswordRequestFormMock::class);
    }

    protected function createCaptchaFieldExpanderPlugin(): UserPasswordResetRequestFormExpanderPluginInterface
    {
        $userPasswordResetRequestFormExpanderPluginMock = $this->createMock(UserPasswordResetRequestFormExpanderPluginInterface::class);
        $userPasswordResetRequestFormExpanderPluginMock->expects($this->once())
            ->method('expand')
            ->willReturnCallback(function (FormBuilderInterface $builder): FormBuilderInterface {
                return $builder->add(static::FIELD_CAPTCHA, TextType::class);
            });

        return $userPasswordResetRequestFormExpanderPluginMock;
    }
}
