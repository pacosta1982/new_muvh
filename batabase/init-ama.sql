CREATE TABLE "applicant_answers" (
  "id" serial8,
  "applicant_questionnaire_id" int2,
  "answer" char(1),
  "extended_value" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "applicant_contact_methods" (
  "id" serial2,
  "applicant_id" int8,
  "contact_method_id" int2,
  "description" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "applicant_disabilities" (
  "id" serial2,
  "applicant_id" int8 NOT NULL,
  "disability_id" int2 NOT NULL,
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "applicant_diseases" (
  "id" serial2,
  "applicant_id" int8 NOT NULL,
  "disease_id" int2 NOT NULL,
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "applicant_quretionnaire" (
  "id" serial2,
  "applicant_id" int8,
  "quiestionnaire_template_id" int2,
  PRIMARY KEY ("id")
);

CREATE TABLE "applicant_relationships" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  CONSTRAINT "_copy_3" PRIMARY KEY ("id")
);

CREATE TABLE "applicant_statuses" (
  "id" serial2,
  "applicant_id" int8,
  "status_id" int2,
  "file_number" varchar(20),
  "financial_entity_id" varchar(20),
  "atc_id" varchar(20),
  "entity_id" varchar(20),
  "user_id" int4,
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "applicants" (
  "id" serial8,
  "names" varchar(255),
  "last_names" varchar(255),
  "birthdate" timestamp,
  "gender" char(1),
  "state_id" int2,
  "city_id" int8,
  "education_level" int2,
  "government_id" varchar(20),
  "marital_status" char(5),
  "pregnant" bool,
  "pregnancy_due_date" int2,
  "parent_applicant" int8,
  "applicant_relationship" int2,
  "cadaster" varchar(255),
  "property_id" varchar(255),
  "occupation" varchar(255),
  "monthly_income" decimal(10),
  CONSTRAINT "_copy_4" PRIMARY KEY ("id")
);

CREATE TABLE "cities" (
  "id" serial8,
  "name" varchar(255),
  "state_id" int2,
  "created_at" timestamp,
  "updated_at" timestamp,
  CONSTRAINT "_copy_5" PRIMARY KEY ("id")
);

CREATE TABLE "contact_methods" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "disabilities" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "diseases" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "education_levels" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  CONSTRAINT "_copy_6" PRIMARY KEY ("id")
);

CREATE TABLE "financial_entities" (
  "id" serial2,
  "name" varchar(255),
  "financial_entity_type" int2,
  "created_at" timestamp,
  "updated_at" timestamp,
  CONSTRAINT "_copy_1" PRIMARY KEY ("id")
);

CREATE TABLE "financial_entity_types" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  CONSTRAINT "_copy_2" PRIMARY KEY ("id")
);

CREATE TABLE "questionnaire_template_questions" (
  "id" serial2,
  "questionnaire_template_id" int2,
  "question" varchar(255),
  "question_type" char(1),
  "values" varchar(255),
  "extended_value" bool DEFAULT F,
  "extended_placeholder" varchar(255),
  "order" int2,
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "questionnaire_templates" (
  "id" serial2,
  "name" varchar(255),
  "enabled" bool DEFAULT true,
  "questionnaire_type_id" int2,
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "questionnaire_types" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

CREATE TABLE "states" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timest`,
  PRIMARY KEY ("id")
);

CREATE TABLE "statuses" (
  "id" serial2,
  "name" varchar(255),
  "created_at" timestamp,
  "updated_at" timestamp,
  PRIMARY KEY ("id")
);

ALTER TABLE "applicant_answers" ADD CONSTRAINT "fk_applicant_answers_applicant_quretionnaire_1" FOREIGN KEY ("applicant_questionnaire_id") REFERENCES "applicant_quretionnaire" ("id");
ALTER TABLE "applicant_contact_methods" ADD CONSTRAINT "fk_applicant_contact_methods_applicants_1" FOREIGN KEY ("applicant_id") REFERENCES "applicants" ("id");
ALTER TABLE "applicant_contact_methods" ADD CONSTRAINT "fk_applicant_contact_methods_contact_methods_1" FOREIGN KEY ("contact_method_id") REFERENCES "contact_methods" ("id");
ALTER TABLE "applicant_disabilities" ADD CONSTRAINT "fk_applicant_disabilities_disabilities_1" FOREIGN KEY ("disability_id") REFERENCES "disabilities" ("id");
ALTER TABLE "applicant_disabilities" ADD CONSTRAINT "fk_applicant_disabilities_applicants_1" FOREIGN KEY ("applicant_id") REFERENCES "applicants" ("id") ON DELETE CASCADE;
ALTER TABLE "applicant_diseases" ADD CONSTRAINT "fk_applicant_diseases_diseases_1" FOREIGN KEY ("disease_id") REFERENCES "diseases" ("id");
ALTER TABLE "applicant_diseases" ADD CONSTRAINT "fk_applicant_diseases_applicants_1" FOREIGN KEY ("applicant_id") REFERENCES "applicants" ("id") ON DELETE CASCADE;
ALTER TABLE "applicant_quretionnaire" ADD CONSTRAINT "fk_applicant_quretionnaire_applicants_1" FOREIGN KEY ("applicant_id") REFERENCES "applicants" ("id");
ALTER TABLE "applicant_quretionnaire" ADD CONSTRAINT "fk_applicant_quretionnaire_questionnaire_templates_1" FOREIGN KEY ("quiestionnaire_template_id") REFERENCES "questionnaire_templates" ("id");
ALTER TABLE "applicant_statuses" ADD CONSTRAINT "fk_applicant_statuses_applicants_1" FOREIGN KEY ("applicant_id") REFERENCES "applicants" ("id");
ALTER TABLE "applicant_statuses" ADD CONSTRAINT "fk_applicant_statuses_statuses_1" FOREIGN KEY ("status_id") REFERENCES "statuses" ("id");
ALTER TABLE "applicants" ADD CONSTRAINT "fk_applicants_states_1" FOREIGN KEY ("state_id") REFERENCES "states" ("id");
ALTER TABLE "applicants" ADD CONSTRAINT "fk_applicants_cities_1" FOREIGN KEY ("city_id") REFERENCES "cities" ("id");
ALTER TABLE "applicants" ADD CONSTRAINT "fk_applicants_education_levels_1" FOREIGN KEY ("education_level") REFERENCES "education_levels" ("id");
ALTER TABLE "applicants" ADD CONSTRAINT "fk_applicants_applicant_relationships_1" FOREIGN KEY ("applicant_relationship") REFERENCES "applicant_relationships" ("id");
ALTER TABLE "applicants" ADD CONSTRAINT "fk_applicants_applicants_1" FOREIGN KEY ("parent_applicant") REFERENCES "applicants" ("id");
ALTER TABLE "cities" ADD CONSTRAINT "fk_cities_states_1" FOREIGN KEY ("state_id") REFERENCES "states" ("id");
ALTER TABLE "financial_entities" ADD CONSTRAINT "fk_financial_entities_financial_entity_types_1" FOREIGN KEY ("financial_entity_type") REFERENCES "financial_entity_types" ("id");
ALTER TABLE "questionnaire_template_questions" ADD CONSTRAINT "fk_questionnaire_template_questions_questionnaire_templates_1" FOREIGN KEY ("questionnaire_template_id") REFERENCES "questionnaire_templates" ("id");
ALTER TABLE "questionnaire_templates" ADD CONSTRAINT "fk_questionnaire_templates_questionnaire_types_1" FOREIGN KEY ("questionnaire_type_id") REFERENCES "questionnaire_types" ("id");

